<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Response;

/**
 * Two files for search engines: /sitemap.xml lists the pages, and /robots.txt asks them to stay out of the panel.
 * ملفان لمحركات البحث: الأول يعدد صفحات الموقع، والثاني يطلب منها ألا تزور لوحة التحكم
 */
class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        return response()->view('sitemap', [
            'urls' => collect(config('app.locales'))->map(fn (array $locale, string $code) => route('home', ['locale' => $code])),
            'updated' => SiteSetting::current()?->updated_at,
        ])->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        return response(implode("\n", ['User-agent: *', 'Disallow: /admin', '', 'Sitemap: '.route('sitemap'), '']))
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
