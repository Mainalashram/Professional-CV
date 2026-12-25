{{--
    The frame of a section: the heading on one side and the content beside it.
    The heading links to its own section, so the address of any part of the CV can be copied and sent.
    إطار القسم: العنوان في جهة والمحتوى بجانبه
    العنوان رابط إلى قسمه، فيمكن نسخ رابط أي جزء من السيرة وإرساله

    Used in / يُستخدم في: cv/show, components/github
--}}
@props(['id', 'heading', 'topic' => null, 'band' => false])

<section id="{{ $id }}" aria-labelledby="{{ $id }}-heading" data-topic="{{ $topic ?? $id }}" {{ $attributes->class(['section', 'band' => $band]) }}>
    <div class="container section-grid">
        <h2 id="{{ $id }}-heading"><a href="#{{ $id }}">{{ $heading }}</a></h2>
        <div>{{ $slot }}</div>
    </div>
</section>
