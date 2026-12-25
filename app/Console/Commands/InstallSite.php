<?php

namespace App\Console\Commands;

use App\Models\SiteSetting;
use App\Models\User;
use App\Services\CvPdf;
use Database\Seeders\CvSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use PDO;
use Symfony\Component\Console\Exception\InvalidOptionException;
use Throwable;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\password;
use function Laravel\Prompts\select;
use function Laravel\Prompts\spin;
use function Laravel\Prompts\text;

/**
 * Turns a fresh clone into a working site: environment, database, admin account, content, assets and PDF files.
 * يحوّل نسخة جديدة من المشروع إلى موقع يعمل: ملف البيئة وقاعدة البيانات وحساب المدير والمحتوى والتصميم وملفات السيرة
 */
class InstallSite extends Command
{
    protected $signature = 'site:install
        {--url= : Address the site is opened at}
        {--db= : mysql or sqlite}
        {--db-host=} {--db-port=} {--db-database=} {--db-username=} {--db-password=}
        {--name= : Name of the admin}
        {--email= : Email the admin signs in with}
        {--password= : Admin password (for scripted installs only: it stays in the shell history)}
        {--without-content : Start with an empty site instead of the CV in database/seeders}
        {--fresh : Erase an existing site and its uploaded files without asking}
        {--skip-build : Do not build the CSS and JavaScript}';

    protected $description = 'Install the site in one step';

    /**
     * The steps, in order. Every question can also be answered by an option of the command.
     * الخطوات بالترتيب، ويمكن كتابة كل إجابة مع الأمر نفسه بدل انتظار السؤال
     */
    public function handle(CvPdf $pdf): int
    {
        $this->components->info('CV site setup');

        $this->prepareEnvironment();

        if (! $this->prepareDatabase()) {
            return self::FAILURE;
        }

        $admin = new User([
            'name' => $this->answer('name', fn () => text('Your name', required: true), ['required', 'max:255']),
            'email' => $this->answer('email', fn () => text('Email to sign in with', required: true, validate: ['email' => ['email']]), ['required', 'email']),
            'password' => $this->answer('password', fn () => password('Password', required: true, validate: ['password' => Password::defaults()], hint: 'At least 8 characters'), ['required', Password::defaults()]),
        ]);
        $admin->forceFill(['is_admin' => true, 'email_verified_at' => now()])->save();
        $this->components->task('Admin account');

        $this->callSilently('storage:link');
        $this->buildAssets();

        if (! $this->option('without-content')) {
            spin(fn () => $this->callSilently('db:seed', ['--class' => CvSeeder::class, '--force' => true]), 'Adding the content...');
            $this->components->task('Content in every language');
            $this->createPdfs($pdf);
        }

        $url = rtrim(config('app.url'), '/');
        $this->newLine();
        $this->components->twoColumnDetail('Website', $url);
        $this->components->twoColumnDetail('Admin panel', "{$url}/admin");
        $this->components->twoColumnDetail('Sign in with', $admin->email);
        $this->newLine();
        ['host' => $host, 'port' => $port] = parse_url($url) + ['port' => 80];
        $this->components->info(in_array($host, ['localhost', '127.0.0.1'], true)
            ? 'Done. Start it with: php artisan serve'.($port == 8000 ? '' : " --port={$port}")
            : 'Done.');

        return self::SUCCESS;
    }

    /**
     * Creates .env from .env.example, then writes the site address and the encryption key into it.
     * ينشئ ملف البيئة من الملف النموذجي، ثم يكتب فيه رابط الموقع ومفتاح التشفير
     */
    private function prepareEnvironment(): void
    {
        $env = $this->laravel->environmentFilePath();

        if (! file_exists($env)) {
            copy(base_path('.env.example'), $env);
        }

        $url = rtrim($this->option('url') ?? text('Site address', default: config('app.url')), '/');
        $this->setEnv(['APP_URL' => $url]);
        config(['app.url' => $url]);

        if (blank(config('app.key')) || ! str_contains(file_get_contents($env), 'APP_KEY=base64:')) {
            $key = 'base64:'.base64_encode(random_bytes(32));
            $this->setEnv(['APP_KEY' => $key]);
            config(['app.key' => $key]);
        }

        $this->components->task('Environment file');
    }

    /**
     * Connects to MySQL or SQLite and creates the tables. An existing site is erased only after a clear yes.
     * يتصل بقاعدة البيانات وينشئ الجداول، ولا يحذف موقعًا موجودًا إلا بعد موافقة صريحة
     */
    private function prepareDatabase(): bool
    {
        $driver = $this->option('db') ?? select('Database', ['mysql' => 'MySQL / MariaDB', 'sqlite' => 'SQLite (one file, no server)'], default: 'mysql');

        if ($driver === 'sqlite') {
            $path = $this->option('db-database') ?? database_path('database.sqlite');
            $path === ':memory:' || file_exists($path) || touch($path);
            // Without DB_DATABASE the connection uses database/database.sqlite.
            // إذا لم يُكتب اسم القاعدة يُستخدم الملف الافتراضي في مجلد قاعدة البيانات
            $this->setEnv(['DB_CONNECTION' => 'sqlite', 'DB_HOST' => null, 'DB_PORT' => null, 'DB_USERNAME' => null, 'DB_PASSWORD' => null,
                'DB_DATABASE' => $this->option('db-database')]);
            $this->useConnection('sqlite', ['database' => $path]);
        } else {
            $db = [
                'host' => $this->option('db-host') ?? text('Database host', default: env('DB_HOST') ?: '127.0.0.1'),
                'port' => $this->option('db-port') ?? text('Database port', default: (string) (env('DB_PORT') ?: '3306')),
                'database' => $this->option('db-database') ?? text('Database name', default: env('DB_DATABASE') ?: 'professional_cv'),
                'username' => $this->option('db-username') ?? text('Database user', default: env('DB_USERNAME') ?: 'root'),
                'password' => $this->option('db-password') ?? password('Database password (leave empty if none)'),
            ];

            try {
                $pdo = new PDO("mysql:host={$db['host']};port={$db['port']}", $db['username'], $db['password']);
                $pdo->exec('CREATE DATABASE IF NOT EXISTS `'.str_replace('`', '', $db['database']).'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            } catch (Throwable $e) {
                $this->components->error('Could not reach the database: '.$e->getMessage());

                return false;
            }

            $this->setEnv(['DB_CONNECTION' => 'mysql', ...collect($db)->mapWithKeys(fn ($value, $key) => ['DB_'.strtoupper($key) => $value])->all()]);
            $this->useConnection('mysql', $db);
        }

        $installed = rescue(fn () => Schema::hasTable('users') && User::query()->exists(), false, report: false);

        if ($installed && ! $this->option('fresh') && ! confirm('A site is already installed in this database. Erase its content and uploaded files, and start over?', default: false)) {
            $this->components->warn('Nothing was changed.');

            return false;
        }

        // A database that has tables but no admin yet keeps its content: the seeder skips what is already there.
        // قاعدة فيها جداول وليس فيها مدير تحتفظ بمحتواها، لأن ملف التعبئة يتجاوز ما هو موجود
        spin(fn () => $this->callSilently($installed ? 'migrate:fresh' : 'migrate', ['--force' => true]), 'Creating the tables...');
        $this->callSilently('cache:clear');

        if ($installed) {
            array_map(SiteSetting::disk()->deleteDirectory(...), SiteSetting::disk()->directories());
        }

        $this->components->task('Database');

        return true;
    }

    /**
     * Builds the CSS and JavaScript, unless they are already there.
     * يبني ملفات التصميم والجافاسكربت، إلا إذا كانت موجودة
     */
    private function buildAssets(): void
    {
        if ($this->option('skip-build') || file_exists(public_path('build/manifest.json'))) {
            return;
        }

        if (! Process::run('npm --version')->successful()) {
            $this->components->warn('Node.js was not found. Install it, then run: npm install && npm run build');

            return;
        }

        $built = spin(fn () => Process::timeout(900)->path(base_path())->run('npm ci --ignore-scripts')->successful()
            && Process::timeout(900)->path(base_path())->run('npm run build')->successful(), 'Building the styles and scripts...');

        $built
            ? $this->components->task('Styles and scripts')
            : $this->components->warn('The build failed. Run it yourself to see why: npm install && npm run build');
    }

    /**
     * Without a browser on this machine the site still offers the CV as a page that prints as one.
     * إذا لم يوجد متصفح على الجهاز يعرض الموقع السيرة كصفحة جاهزة للطباعة
     */
    private function createPdfs(CvPdf $pdf): void
    {
        if (! $pdf->isAvailable() || ! file_exists(public_path('build/manifest.json'))) {
            $this->components->warn('The PDF files were not created. Install Chrome or Edge, then run: php artisan cv:pdf');

            return;
        }

        spin(fn () => $this->callSilently('cv:pdf'), 'Creating the PDF files...') === self::SUCCESS
            ? $this->components->task('PDF files')
            : $this->components->warn('The PDF files were not created. Run this to see why: php artisan cv:pdf');
    }

    /**
     * Points this run at the chosen database; .env holds it for the next ones.
     * يوجّه التشغيل الحالي إلى القاعدة المختارة، أما المرات القادمة فتقرأ ملف البيئة
     */
    private function useConnection(string $driver, array $settings): void
    {
        $current = config("database.connections.{$driver}");

        if (config('database.default') === $driver && array_intersect_key($current, $settings) == $settings) {
            return;
        }

        config(['database.default' => $driver, "database.connections.{$driver}" => [...$current, ...$settings]]);
        DB::purge($driver);
        // The cache is in the database too, and may already hold the previous connection.
        // الذاكرة المؤقتة موجودة في قاعدة البيانات أيضًا، وقد تكون متصلة بالقاعدة السابقة
        Cache::purge();
    }

    /**
     * Takes a value from its option or a prompt, and checks option values the prompt would have checked.
     * يأخذ القيمة من الأمر أو يسأل عنها، ويفحص القيمة المكتوبة مع الأمر بالقواعد نفسها
     */
    private function answer(string $option, callable $prompt, array $rules): string
    {
        $value = $this->option($option) ?? $prompt();
        $validator = Validator::make([$option => $value], [$option => $rules]);

        if ($validator->fails()) {
            throw new InvalidOptionException($validator->errors()->first());
        }

        return $value;
    }

    /**
     * Writes values into .env; null comments the line out.
     * يكتب القيم في ملف البيئة، والقيمة الفارغة تعطّل السطر
     */
    private function setEnv(array $values): void
    {
        $path = $this->laravel->environmentFilePath();
        $content = file_get_contents($path);

        foreach ($values as $key => $value) {
            $line = $value === null ? "# {$key}=" : $key.'='.(preg_match('/[\s#"\'$]/', (string) $value) ? '"'.addcslashes((string) $value, '"\\$').'"' : $value);
            // An active line is replaced before a commented one with the same name.
            // السطر الفعّال يُستبدل قبل السطر المعطّل الذي له الاسم نفسه
            $pattern = preg_match("/^{$key}=.*$/m", $content) ? "/^{$key}=.*$/m" : "/^#\s*{$key}=.*$/m";

            if ($value === null) {
                $content = preg_replace("/^{$key}=.*$/m", $line, $content);
            } elseif (preg_match($pattern, $content)) {
                $content = preg_replace($pattern, str_replace(['\\', '$'], ['\\\\', '\\$'], $line), $content, 1);
            } else {
                $content = rtrim($content)."\n{$line}\n";
            }
        }

        file_put_contents($path, $content);
    }
}
