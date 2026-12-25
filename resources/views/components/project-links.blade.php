{{--
    The buttons under a project: visit the site, open the code, or a note when the code is private.
    أزرار المشروع: زيارة الموقع أو فتح الكود، أو ملاحظة عندما يكون الكود خاصًا

    Used in / يُستخدم في: components/project
--}}
@props(['project'])

@use('App\Support\BrandIcon')

@if ($project->live_url || $project->source_url || $project->note)
    <ul class="actions">
        @if ($project->live_url)
            <li><a class="button button-small" href="{{ $project->live_url }}" target="_blank" rel="noopener">{{ __('site.project.visit') }} {{ svg('heroicon-o-arrow-up-right', 'icon icon-directional icon-out') }}</a></li>
        @endif
        @if ($project->source_url)
            <li><a class="button button-quiet button-small" href="{{ $project->source_url }}" target="_blank" rel="noopener">{{ BrandIcon::svg('github') }} {{ $project->source_label ?: __('site.project.source') }}</a></li>
        @elseif ($project->note)
            <li class="note">{{ svg($project->live_url ? 'heroicon-o-lock-closed' : 'heroicon-o-information-circle', 'icon') }} {{ $project->note }}</li>
        @endif
    </ul>
@endif
