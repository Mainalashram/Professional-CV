<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Uri;
use Livewire\Livewire;
use Symfony\Component\HttpFoundation\Response;

/**
 * The panel language lives in a cookie rather than the session, so it survives signing out.
 * Links switch it with ?locale=xx, which is stored and then dropped from the URL.
 * لغة لوحة التحكم محفوظة في الكوكيز وليس في الجلسة، فتبقى بعد تسجيل الخروج
 * وتتغير من رابط يحمل اللغة الجديدة، ثم تُحذف اللغة من الرابط بعد حفظها
 */
class SetAdminLocale
{
    public const COOKIE = 'admin_locale';

    public function handle(Request $request, Closure $next): Response
    {
        $locales = config('app.locales');
        $requested = $request->query('locale');

        if ($request->isMethod('GET') && isset($locales[$requested])) {
            // Remembered for a year.
            // تبقى محفوظة سنة كاملة
            Cookie::queue(self::COOKIE, $requested, 60 * 24 * 365);

            return redirect()->to($request->fullUrlWithoutQuery('locale'));
        }

        $locale = $request->cookie(self::COOKIE);

        App::setLocale(isset($locales[$locale]) ? $locale : config('app.default_locale'));

        return $next($request);
    }

    /**
     * The current page with the locale switch applied. Livewire re-renders report their own
     * endpoint as the request URL, so the page URL is taken from Livewire there.
     * رابط الصفحة الحالية مع اللغة الجديدة
     * التحديثات الجزئية داخل اللوحة لها عنوان خاص بها، لذلك يؤخذ رابط الصفحة الأصلي
     */
    public static function switchUrl(string $locale): string
    {
        $page = Livewire::isLivewireRequest() ? Livewire::originalUrl() : request()->fullUrl();

        return (string) Uri::of($page)->withQuery(['locale' => $locale]);
    }
}
