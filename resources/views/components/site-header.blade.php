{{--
    The bar at the top: name, menu, languages, dark mode and the CV button. On a phone the menu opens from a button.
    الشريط العلوي: الاسم والقائمة واللغات والوضع الداكن وزر السيرة، وعلى الهاتف تفتح القائمة من زر

    Used in / يُستخدم في: cv/show, errors/layout
--}}
@props(['settings', 'sections' => ['technologies', 'projects', 'experience', 'education', 'contact']])

<header class="site-header on-ink">
    <div class="container">
        <a class="brand" href="{{ route('home') }}"><bdi>{{ $settings->brand ?: $settings->name ?: config('app.name') }}</bdi></a>

        <nav class="site-nav" aria-label="{{ __('site.menu') }}" data-nav>
            @foreach ($sections as $section)
                <a href="{{ route('home') }}#{{ $section }}">{{ __("site.nav.{$section}") }}</a>
            @endforeach
        </nav>

        <div class="site-tools">
            <nav class="site-languages" aria-label="{{ __('site.languages_menu') }}">
                @foreach (config('app.locales') as $code => $locale)
                    <a href="{{ route('home', ['locale' => $code]) }}" hreflang="{{ $code }}" lang="{{ $code }}" title="{{ $locale['name'] }}" aria-label="{{ $locale['name'] }}"
                       @if ($code === app()->getLocale()) aria-current="true" @endif>{{ strtoupper($code) }}</a>
                @endforeach
            </nav>
            <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-pressed="false" aria-label="{{ __('site.toggle_theme') }}" title="{{ __('site.toggle_theme') }}">
                {{ svg('heroicon-o-moon', 'icon icon-moon') }}{{ svg('heroicon-o-sun', 'icon icon-sun') }}
            </button>
            <a class="button button-small header-cv" href="{{ route('cv') }}">{{ svg('heroicon-o-arrow-down-tray', 'icon icon-down') }} {{ __('site.download_cv') }}</a>

            <details class="site-menu" data-menu>
                <summary class="icon-button" aria-label="{{ __('site.open_menu') }}" title="{{ __('site.open_menu') }}">{{ svg('heroicon-o-bars-3', 'icon icon-open') }}{{ svg('heroicon-o-x-mark', 'icon icon-close') }}</summary>
                <nav aria-label="{{ __('site.menu') }}" data-nav>
                    @foreach ($sections as $section)
                        <a href="{{ route('home') }}#{{ $section }}">{{ __("site.nav.{$section}") }}</a>
                    @endforeach
                    <a class="button" href="{{ route('cv') }}">{{ svg('heroicon-o-arrow-down-tray', 'icon icon-down') }} {{ __('site.download_cv') }}</a>
                </nav>
            </details>
        </div>
    </div>
</header>
