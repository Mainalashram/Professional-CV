{{--
    Title, description and sharing picture, for search engines and social networks. The texts come from the site settings.
    العنوان والوصف وصورة المشاركة لمحركات البحث ومواقع التواصل، ونصوصها من إعدادات الموقع

    Used in / يُستخدم في: components/layout
--}}
@props(['settings', 'title' => null, 'robots' => null])

@php
    $siteName = $settings->name ?: config('app.name');
    $fullTitle = $title ? "{$title} | {$siteName}" : ($settings->seo_title ?: collect([$siteName, $settings->headline])->filter()->implode(' | '));
    $description = Str::limit((string) ($settings->seo_description ?: $settings->intro), 157, '…', preserveWords: true);
    $image = $settings->fileUrl('og_image');
    $ogLocales = ['ar' => 'ar_AR', 'en' => 'en_US', 'tr' => 'tr_TR'];
@endphp

<title>{{ $fullTitle }}</title>
@if ($robots)
    <meta name="robots" content="{{ $robots }}">
@else
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @foreach (array_keys(config('app.locales')) as $code)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ route('home', ['locale' => $code]) }}">
    @endforeach
    {{-- The bare address opens in the visitor's own language.
         الرابط بدون لغة يفتح بلغة الزائر --}}
    <link rel="alternate" hreflang="x-default" href="{{ url('/') }}">

    <meta property="og:type" content="profile">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="{{ $ogLocales[app()->getLocale()] ?? app()->getLocale() }}">
    @if ($image)
        <meta property="og:image" content="{{ $image }}">
    @endif
    <meta name="twitter:card" content="{{ $image ? 'summary_large_image' : 'summary' }}">
@endif
