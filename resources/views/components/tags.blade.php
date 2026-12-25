{{--
    The technologies of a project, each with its logo when there is one.
    تقنيات المشروع، ومع كل واحدة شعارها إن وُجد

    Used in / يُستخدم في: components/project
--}}
@props(['tags'])

@use('App\Support\BrandIcon')

@if ($tags)
    <ul class="tags">
        @foreach ($tags as $tag)
            <li>{{ BrandIcon::svg(BrandIcon::matching($tag), inBrandColor: true) }}<bdi>{{ $tag }}</bdi></li>
        @endforeach
    </ul>
@endif
