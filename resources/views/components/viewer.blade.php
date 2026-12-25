{{--
    The window that enlarges any picture on the page. app.js fills it; without the script a picture opens on its own.
    النافذة التي تكبّر أي صورة في الصفحة، وملف الجافاسكربت هو الذي يملؤها

    Used in / يُستخدم في: cv/show
--}}
<dialog class="viewer on-ink" data-viewer aria-labelledby="viewer-caption">
    <p class="viewer-bar"><span id="viewer-caption" data-viewer-caption></span> <bdi dir="ltr" data-viewer-position></bdi></p>
    <form method="dialog"><button class="viewer-close" aria-label="{{ __('site.gallery.close') }}" title="{{ __('site.gallery.close') }}">{{ svg('heroicon-o-x-mark', 'icon') }}</button></form>
    <button class="viewer-step" type="button" data-viewer-step="-1" aria-label="{{ __('site.gallery.previous') }}" title="{{ __('site.gallery.previous') }}">{{ svg('heroicon-o-chevron-left', 'icon icon-directional') }}</button>
    <div class="viewer-stage" data-viewer-stage></div>
    <button class="viewer-step" type="button" data-viewer-step="1" aria-label="{{ __('site.gallery.next') }}" title="{{ __('site.gallery.next') }}">{{ svg('heroicon-o-chevron-right', 'icon icon-directional') }}</button>
</dialog>
