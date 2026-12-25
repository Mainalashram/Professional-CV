<?php

// The install command and the first content.
// أمر تجهيز الموقع والمحتوى الأول

use App\Models\Certificate;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\CvSeeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Console\Exception\InvalidOptionException;

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('public');
    // The PDF files have their own test, and need a browser.
    // لملفات السيرة اختبار خاص بها، وهي تحتاج متصفحًا
    config(['services.cv.browser' => 'none']);
    $this->envPath = storage_path('framework/testing/install-'.uniqid());
    File::ensureDirectoryExists($this->envPath);
    $this->app->useEnvironmentPath($this->envPath);
});

afterEach(fn () => File::deleteDirectory($this->envPath));

$install = fn (array $options = []) => [
    '--url' => 'https://cv.test', '--db' => 'sqlite', '--db-database' => ':memory:',
    '--name' => 'Main Alashram', '--email' => 'owner@cv.test', '--password' => 'a-strong-pass-42',
    '--skip-build' => true, '--no-interaction' => true, ...$options,
];

it('installs a working site in one command', function () use ($install) {
    $this->artisan('site:install', $install())->assertSuccessful();

    expect(File::get($this->envPath.'/.env'))->toContain('APP_URL=https://cv.test', 'DB_CONNECTION=sqlite')
        ->toMatch('/^APP_KEY=base64:.{44}$/m')
        ->not->toContain('a-strong-pass-42')
        ->and(User::sole())->is_admin->toBeTrue()->email->toBe('owner@cv.test');

    $names = SiteSetting::current()->getTranslations('name');
    foreach (['ar', 'en', 'tr'] as $locale) {
        $this->get("/{$locale}")->assertOk()->assertSee($names[$locale])->assertSee('futurebuilders.com.tr');
    }
});

it('can start with an empty site', function () use ($install) {
    $this->artisan('site:install', $install(['--without-content' => true]))->assertSuccessful();

    expect(Project::count())->toBe(0)->and(User::count())->toBe(1);
    $this->get('/ar')->assertOk();
});

it('asks before it erases an existing site', function () use ($install) {
    createAdmin();
    Project::create(['title' => 'Mine']);

    $this->artisan('site:install', [...$install(), '--no-interaction' => false])
        ->expectsConfirmation('A site is already installed in this database. Erase its content and uploaded files, and start over?', 'no')
        ->assertFailed();

    expect(Project::sole()->title)->toBe('Mine');
});

it('starts over with nothing left of the old site', function () use ($install) {
    createAdmin();
    Project::create(['title' => 'Mine', 'cover_image' => 'projects/old']);
    Storage::disk('public')->put('projects/old/large.webp', 'x');
    // SQLite cannot be emptied inside the transaction every test runs in.
    // لا يمكن تفريغ قاعدة البيانات داخل العملية التي يعمل فيها كل اختبار
    DB::commit();

    $this->artisan('site:install', $install(['--fresh' => true, '--without-content' => true]))->assertSuccessful();

    expect(Project::count())->toBe(0)->and(User::sole()->email)->toBe('owner@cv.test');
    Storage::disk('public')->assertMissing('projects/old/large.webp');
});

it('moves everything to the chosen database, the cache included', function () use ($install) {
    // This test leaves the shared test database, so its transaction ends here.
    // هذا الاختبار يترك القاعدة المشتركة، لذلك تنتهي عمليته هنا
    DB::rollBack();
    config(['cache.default' => 'database', 'database.default' => 'previous',
        'database.connections.previous' => ['driver' => 'sqlite', 'database' => 'not-there.sqlite']]);
    // Something opened the cache before the installer asked which database to use.
    // كأن شيئًا استخدم الذاكرة المؤقتة قبل اختيار قاعدة البيانات
    Cache::store();

    $this->artisan('site:install', $install(['--db-database' => "{$this->envPath}/site.sqlite", '--without-content' => true]))->assertSuccessful();

    Cache::put('answer', 42);
    expect(User::count())->toBe(1)->and(DB::table('cache')->where('key', 'like', '%answer')->exists())->toBeTrue();

    // Windows cannot delete the file while it is open.
    // ويندوز لا يحذف الملف وهو مفتوح
    DB::purge();
    config(['database.connections.sqlite.database' => ':memory:']);
});

it('checks the options a prompt would have checked', function () use ($install) {
    $this->artisan('site:install', $install(['--email' => 'not-an-email', '--without-content' => true]));
})->throws(InvalidOptionException::class);

it('fills the site with content in every language, once', function () {
    $this->seed(CvSeeder::class);

    $missing = [];
    foreach ([SiteSetting::class, ...array_map(fn (string $name) => "App\\Models\\{$name}", ['Project', 'Experience', 'Education', 'Certificate', 'Skill', 'SpokenLanguage'])] as $model) {
        foreach ($model::all() as $item) {
            foreach ($item->translatable as $attribute) {
                $languages = array_keys($item->getTranslations($attribute));
                if ($languages !== [] && array_diff(['ar', 'en', 'tr'], $languages) !== []) {
                    $missing[] = class_basename($model)."#{$item->id}.{$attribute}";
                }
            }
        }
    }
    expect($missing)->toBe([])
        ->and(Project::count())->toBe(7)
        ->and(Certificate::count())->toBe(3)
        ->and(ProjectImage::pluck('device')->unique()->count())->toBe(3);

    foreach ([...Project::whereNotNull('cover_image')->pluck('cover_image'), ...ProjectImage::pluck('path')] as $directory) {
        Storage::disk('public')->assertExists("{$directory}/large.webp");
    }

    Storage::disk('public')->assertExists(Certificate::whereNotNull('file')->pluck('file')->all());

    Project::first()->update(['title' => ['ar' => 'عدّلته من اللوحة']]);
    $this->seed(CvSeeder::class);
    expect(Project::count())->toBe(7)->and(Project::first()->getTranslation('title', 'ar'))->toBe('عدّلته من اللوحة');
});
