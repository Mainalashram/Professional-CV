{{--
    One project: pictures, title, technologies, description and buttons.
    مشروع واحد: الصور والعنوان والتقنيات والوصف والأزرار

    Used in / يُستخدم في: cv/show
--}}
@props(['project', 'lead' => false])

@use('App\Support\BrandIcon')

<article id="project-{{ $project->id }}" @class(['project', 'project-lead' => $lead])>
    @if ($project->preview)
        <x-gallery :$project :$lead />
    @else
        {{-- A project without pictures shows what it was built with. The names are in the tags below.
             المشروع الذي ليس له صور يعرض شعارات تقنياته --}}
        <p class="project-stack" aria-hidden="true">
            @forelse (array_filter(array_map(BrandIcon::matching(...), $project->tags ?? [])) as $icon)
                {{ BrandIcon::svg($icon, inBrandColor: true) }}
            @empty
                {{ svg('heroicon-o-code-bracket', 'icon') }}
            @endforelse
        </p>
    @endif
    <div class="project-text">
        <h3>{{ $project->title }}</h3>
        <x-tags :tags="$project->tags" />
        <div class="prose">{!! Str::sanitizeHtml((string) $project->description) !!}</div>
        <x-project-links :$project />
    </div>
</article>
