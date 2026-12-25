{{--
    The list of pages for search engines, at /sitemap.xml. The first line of code stays attached: nothing may come before it.
    قائمة صفحات الموقع لمحركات البحث، ولا تترك أي فراغ قبل السطر الأول من الكود

    Used in / يُستخدم في: app/Http/Controllers/SitemapController.php
--}}{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($urls as $url)
    <url>
        <loc>{{ $url }}</loc>
@if ($updated)
        <lastmod>{{ $updated->toAtomString() }}</lastmod>
@endif
@foreach ($urls as $code => $alternate)
        <xhtml:link rel="alternate" hreflang="{{ $code }}" href="{{ $alternate }}" />
@endforeach
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ url('/') }}" />
    </url>
@endforeach
</urlset>
