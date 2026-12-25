{{--
    Recent GitHub activity: number of repositories, languages and latest updates. The GitHubProfile service fetches it.
    النشاط البرمجي الأخير: عدد المشاريع المنشورة واللغات وآخر التحديثات

    Used in / يُستخدم في: cv/show
--}}
@props(['github', 'url'])

@use('App\Support\BrandIcon')
@use('Illuminate\Support\Carbon')

@php
    $total = array_sum($github['languages']) ?: 1;
    $offset = 0;
@endphp

<x-section id="github" :heading="__('site.headings.github')" topic="projects" band>
    <div class="github-summary">
        <p>{{ BrandIcon::svg('github') }} {{ trans_choice('site.github.repositories', $github['repositories']) }}</p>
        <a class="button button-quiet button-small" href="{{ $url }}?tab=repositories" target="_blank" rel="noopener">{{ __('site.github.profile') }} {{ svg('heroicon-o-arrow-up-right', 'icon icon-directional icon-out') }}</a>
    </div>
    @if ($github['languages'])
        {{-- How many repositories use each language. The list below says the same in words.
             عدد المشاريع لكل لغة برمجة، والقائمة التي تحته تقول الشيء نفسه بالكلمات --}}
        <svg class="github-bar" viewBox="0 0 100 1" preserveAspectRatio="none" aria-hidden="true">
            @foreach ($github['languages'] as $count)
                <rect class="language-{{ $loop->iteration }}" x="{{ round($offset / $total * 100, 2) }}" width="{{ round($count / $total * 100, 2) }}" height="1" />
                @php($offset += $count)
            @endforeach
        </svg>
        <ul class="github-languages">
            @foreach ($github['languages'] as $language => $count)
                <li><svg class="github-dot" viewBox="0 0 8 8" aria-hidden="true"><circle class="language-{{ $loop->iteration }}" cx="4" cy="4" r="4" /></svg> <bdi dir="ltr">{{ $language }}</bdi> <bdi class="github-count" dir="ltr">{{ $count }}</bdi></li>
            @endforeach
        </ul>
    @endif
    <ul class="repositories">
        @foreach ($github['recent'] as $repository)
            <li>
                <a class="repository" href="{{ $repository['url'] }}" target="_blank" rel="noopener">
                    <bdi class="repository-name" dir="ltr">{{ $repository['name'] }}</bdi>
                    <time datetime="{{ $repository['pushed_at'] }}">{{ __('site.github.updated', ['date' => Carbon::parse($repository['pushed_at'])->translatedFormat('j F Y')]) }}</time>
                    {{ svg('heroicon-o-arrow-up-right', 'icon icon-directional icon-out') }}
                </a>
            </li>
        @endforeach
    </ul>
</x-section>
