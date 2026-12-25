{{--
    All pictures of a project in one strip that scrolls sideways, each device in a frame of its own.
    It works by scrolling alone; app.js adds the arrows, keeps the device buttons in step and enlarges a picture on click.
    كل صور المشروع في شريط واحد يتحرك أفقيًا، ولكل جهاز إطاره
    يعمل بالتمرير وحده، وملف الجافاسكربت يضيف الأسهم وأزرار الأجهزة وتكبير الصورة

    Used in / يُستخدم في: components/project
--}}
@props(['project', 'lead' => false])

@use('App\Enums\Device')
@use('App\Services\ImageService')

@php
    $groups = $project->screens()->map->pluck('path')->when($project->cover_image, fn ($screens, $cover) => $screens->prepend(collect([$cover]), 'overview'));
    $label = fn (string $group) => Device::tryFrom($group)?->label() ?? __('site.gallery.overview');
    $count = $groups->flatten()->count();
    $sizes = fn (string $group) => match ($group) {
        'mobile' => $lead ? '14rem' : '11rem',
        'tablet' => $lead ? '22rem' : '17rem',
        default => $lead ? '(min-width: 64rem) 48rem, 90vw' : '(min-width: 64rem) 36rem, 90vw',
    };
@endphp

<div class="gallery" data-gallery>
    <ul class="gallery-strip" aria-label="{{ __('site.gallery.pictures', ['title' => $project->title]) }}" data-gallery-strip>
        @foreach ($groups as $group => $paths)
            @foreach ($paths as $path)
                <li class="shot shot-{{ $group }}" data-group="{{ $group }}" @if ($loop->first) id="project-{{ $project->id }}-{{ $group }}" @endif>
                    <a href="{{ app(ImageService::class)->urls($path)['large'] }}" data-caption="{{ $project->title }}" data-device="{{ $label($group) }}" title="{{ __('site.gallery.enlarge') }}">
                        <x-picture :src="$path" :alt="$project->title.' – '.$label($group).($paths->count() > 1 ? ' '.$loop->iteration : '')" :sizes="$sizes($group)" />
                    </a>
                </li>
            @endforeach
        @endforeach
    </ul>
    @if ($count > 1)
        <div class="gallery-bar">
            <ul class="gallery-devices">
                @foreach ($groups->keys() as $group)
                    <li><a href="#project-{{ $project->id }}-{{ $group }}" data-gallery-group="{{ $group }}" title="{{ $label($group) }}" @if ($loop->first) aria-current="true" @endif>{{ svg(Device::tryFrom($group)?->icon() ?? 'heroicon-o-photo', 'icon') }}<span>{{ $label($group) }}</span></a></li>
                @endforeach
            </ul>
            <div class="gallery-steps">
                <button type="button" data-gallery-step="-1" aria-label="{{ __('site.gallery.previous') }}" title="{{ __('site.gallery.previous') }}">{{ svg('heroicon-o-chevron-left', 'icon icon-directional') }}</button>
                <bdi dir="ltr" data-gallery-position>1/{{ $count }}</bdi>
                <button type="button" data-gallery-step="1" aria-label="{{ __('site.gallery.next') }}" title="{{ __('site.gallery.next') }}">{{ svg('heroicon-o-chevron-right', 'icon icon-directional') }}</button>
            </div>
        </div>
    @endif
</div>
