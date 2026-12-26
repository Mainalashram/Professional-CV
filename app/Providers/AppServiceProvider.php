<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Console\ServeCommand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Spatie\Translatable\Facades\Translatable;

/**
 * Rules for the whole site, set before a request is answered.
 * قواعد للموقع كله، تُضبط قبل الرد على أي طلب
 */
class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Error details never reach visitors on the live site, whatever the .env says.
        // تفاصيل الأخطاء لا تصل إلى الزوار في الموقع المنشور، مهما كان مكتوبًا في ملف البيئة
        if ($this->app->isProduction()) {
            config(['app.debug' => false]);
        }

        // While working on the site, a dev server that was closed by force must not leave the pages without their design.
        // أثناء العمل على الموقع: إغلاق خادم التطوير فجأة لا يترك الصفحات بلا تصميم
        if ($this->app->isLocal()) {
            $this->forgetClosedDevServer();
        }

        // Uploaded files follow the address the site is opened at, so images work on any port, domain or subfolder.
        // روابط الملفات المرفوعة تتبع عنوان الموقع الحالي، فتعمل الصور على أي نطاق أو منفذ
        config(['filesystems.disks.public.url' => asset('storage')]);

        // "php artisan serve" hides these from PHP, and on Windows no file can be uploaded without them.
        // أمر التشغيل المحلي يخفي هذه المتغيرات، وبدونها لا يمكن رفع أي ملف على ويندوز
        array_push(ServeCommand::$passthroughVariables, 'TEMP', 'TMP');

        // The export holds the messages visitors sent.
        // نسخة قاعدة البيانات فيها رسائل الزوار، لذلك هي للمدير فقط
        Gate::define('export-database', fn (User $user): bool => $user->is_admin);

        // A text missing in one language falls back to the default one, then to whichever language has it.
        // النص الناقص في لغة يظهر باللغة الأساسية، ثم بأي لغة موجودة
        Translatable::fallback(fallbackAny: true);

        // Too many messages return to the form with a polite note instead of an error page.
        // The limit is 5 messages in 10 minutes.
        // الحد خمس رسائل كل عشر دقائق من كل زائر، وبعدها يعود إلى النموذج مع تنبيه لطيف
        RateLimiter::for('messages', fn (Request $request) => Limit::perMinutes(10, 5)->by($request->ip())
            ->response(fn () => back()->withInput()->withErrors(['form' => __('site.contact.too_many')])->withFragment('message')));
    }

    /**
     * "npm run dev" writes its address into public/hot and deletes the file when it ends. Closed by force it leaves
     * the file behind, and the pages would ask for their design at an address that no longer answers.
     * Without the file they use the finished design in public/build.
     * خادم التطوير يكتب عنوانه في ملف ويحذفه عند إغلاقه، فإذا أُغلق فجأة بقي الملف وفتح الموقع بلا تصميم.
     * لذلك يُحذف العنوان الذي لا يُجيب، فتعود الصفحات إلى ملفات التصميم الجاهزة
     */
    private function forgetClosedDevServer(): void
    {
        $file = Vite::hotFile();

        if (! is_file($file)) {
            return;
        }

        $address = parse_url(trim((string) file_get_contents($file)));
        $answer = @fsockopen($address['host'] ?? '', $address['port'] ?? 80, timeout: 0.5);

        $answer ? fclose($answer) : File::delete($file);
    }
}
