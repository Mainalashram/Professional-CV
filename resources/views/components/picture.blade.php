{{--
    A picture in three sizes. The browser loads the one that fits the screen.
    صورة بثلاثة مقاسات، والمتصفح يحمّل المناسب للشاشة

    Used in / يُستخدم في: cv/show, components/gallery
--}}
@props(['src', 'alt' => '', 'sizes' => '100vw', 'loading' => 'lazy'])

@use('App\Services\ImageService')
@use('Illuminate\Support\Facades\Storage')

@php
    $urls = app(ImageService::class)->urls($src);
    // The size is read from the file, so the page does not jump while the picture loads.
    // المقاس يُقرأ من الملف، فلا تقفز الصفحة أثناء تحميل الصورة
    [$width, $height] = @getimagesize(Storage::disk(ImageService::DISK)->path("{$src}/large.webp")) ?: [null, null];
    // Pictures are never enlarged, so a small original has the same width in more than one size.
    // الصور لا تُكبَّر أبدًا، فقد يتساوى العرض في أكثر من مقاس
    $srcset = collect($urls)
        ->mapWithKeys(fn (string $url, string $size) => [min(ImageService::SIZES[$size], $width ?? PHP_INT_MAX) => $url])
        ->map(fn (string $url, int $pixels) => "{$url} {$pixels}w")
        ->implode(', ');
@endphp

<img src="{{ $urls['medium'] }}" srcset="{{ $srcset }}" sizes="{{ $sizes }}" alt="{{ $alt }}"
     @if ($width) width="{{ $width }}" height="{{ $height }}" @endif
     loading="{{ $loading }}" @if ($loading === 'eager') fetchpriority="high" @endif decoding="async" {{ $attributes }}>
