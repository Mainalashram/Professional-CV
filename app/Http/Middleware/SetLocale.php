<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Reads the language from the address (/ar, /en, /tr) and sets it for the texts, the links and the page direction.
 * يقرأ اللغة من الرابط، ويضبط عليها النصوص والروابط واتجاه الصفحة
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1);
        $locales = config('app.locales');

        abort_unless(isset($locales[$locale]), 404);

        App::setLocale($locale);
        // Links made with route() get the current language by themselves, and every Blade file knows $lang and $dir.
        // الروابط تأخذ اللغة الحالية تلقائيًا، وكل ملفات العرض تعرف اللغة والاتجاه
        URL::defaults(['locale' => $locale]);
        View::share(['lang' => $locale, 'dir' => $locales[$locale]['dir']]);

        // Keeps {locale} out of controller arguments; URL::defaults fills it back when generating URLs.
        // تُحذف اللغة من معطيات المتحكم، وتعود وحدها عند إنشاء الروابط
        $request->route()->forgetParameter('locale');

        return $next($request);
    }
}
