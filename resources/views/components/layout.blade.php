{{--
    The skeleton of every public page: its head, the fonts, and the CSS and JavaScript files. The page itself goes inside.
    هيكل كل صفحة في الموقع: رأس الصفحة والخطوط وملفات التنسيق والجافاسكربت، ومحتوى الصفحة يوضع داخله

    Used in / يُستخدم في: cv/show, errors/layout
--}}
@props(['settings', 'title' => null, 'robots' => null])

@use('Illuminate\Support\Facades\Vite')

@php
    $lang = app()->getLocale();
    $dir = config("app.locales.{$lang}.dir");
    // The letters the first screen is written in.
    // حروف الخط التي تحتاجها الشاشة الأولى
    $fonts = ['ar' => ['arabic', 'latin'], 'en' => ['latin'], 'tr' => ['latin', 'latin-ext']][$lang] ?? ['latin'];
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}" dir="{{ $dir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo :$settings :$title :$robots />
    <meta name="theme-color" content="{{ $settings->ink_color }}">
    @if ($favicon = $settings->fileUrl('favicon'))
        <link rel="icon" href="{{ $favicon }}">
    @endif
    @include('partials.theme')
    @foreach ($fonts as $subset)
        <link rel="preload" as="font" type="font/woff2" href="{{ Vite::asset("node_modules/@fontsource-variable/cairo/files/cairo-{$subset}-wght-normal.woff2") }}" crossorigin>
    @endforeach
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{ $head ?? '' }}
</head>
<body {{ $attributes }}>
    <a class="skip-link" href="#main">{{ __('site.skip') }}</a>
    {{ $slot }}
</body>
</html>
