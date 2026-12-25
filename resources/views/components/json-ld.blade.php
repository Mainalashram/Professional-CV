{{--
    Facts about the owner for search engines. Visitors do not see them.
    معلومات عن صاحب السيرة تقرؤها محركات البحث ولا يراها الزائر

    Used in / يُستخدم في: cv/show
--}}
@props(['data'])

<script type="application/ld+json">{!! json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
