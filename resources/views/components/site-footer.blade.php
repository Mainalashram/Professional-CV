{{--
    The bar at the bottom: the year, the name and the way back to the top.
    الشريط السفلي: السنة والاسم وزر العودة إلى الأعلى

    Used in / يُستخدم في: cv/show, errors/layout
--}}
@props(['settings'])

<footer class="site-footer on-ink">
    <div class="container">
        <p>© {{ date('Y') }} {{ $settings->name ?: config('app.name') }}</p>
        <p>{{ __('site.footer') }}</p>
        <a class="button button-quiet button-small" href="#top">{{ __('site.back_to_top') }} {{ svg('heroicon-o-arrow-up', 'icon icon-up') }}</a>
    </div>
</footer>
