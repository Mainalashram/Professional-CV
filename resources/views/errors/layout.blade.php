{{--
    The shared design of all error pages. The texts are in the language files, such as lang/ar/errors.php.
    التصميم المشترك لكل صفحات الأخطاء، ونصوصها في ملفات اللغة

    Used in / يُستخدم في: errors/403, 404, 419, 429, 500, 503
--}}
@php
    // Error pages can render before the locale middleware runs (an unknown address) or after the database failed.
    // قد تظهر صفحة الخطأ قبل تحديد اللغة أو عند تعطّل قاعدة البيانات، لذلك تحدد لغتها بنفسها
    $locale = isset(config('app.locales')[request()->segment(1)]) ? request()->segment(1) : config('app.default_locale');
    app()->setLocale($locale);
    \Illuminate\Support\Facades\URL::defaults(['locale' => $locale]);
    $settings = rescue(fn () => \App\Models\SiteSetting::current(), report: false) ?? new \App\Models\SiteSetting;
    $code = $exception?->getStatusCode() ?? 500;
@endphp

<x-layout :$settings :title="__('errors.'.$code.'.title')" robots="noindex" class="error-page">
    <x-site-header :$settings />

    <main id="main" class="container error">
        <p class="error-code">{{ $code }}</p>
        <h1>{{ __("errors.{$code}.title") }}</h1>
        <p class="error-text">{{ __("errors.{$code}.text") }}</p>
        <ul class="actions">
            <li><a class="button" href="{{ route('home') }}">{{ __('errors.home') }}</a></li>
            @unless (in_array($code, [403, 404]))
                <li><a class="button button-quiet" href="{{ $code === 419 ? url()->previous() : url()->current() }}">{{ __('errors.retry') }}</a></li>
            @endunless
        </ul>
    </main>

    <x-site-footer :$settings />
</x-layout>
