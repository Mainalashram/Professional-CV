{{--
    Links under the panel's login form that change its language.
    روابط تغيير لغة لوحة التحكم تحت نموذج الدخول

    Used in / يُستخدم في: app/Providers/Filament/AdminPanelProvider.php
--}}
@use('App\Http\Middleware\SetAdminLocale')

<nav style="display: flex; justify-content: center; gap: 1rem" aria-label="{{ __('site.languages_menu') }}">
    @foreach (config('app.locales') as $code => $locale)
        <x-filament::link
            :href="SetAdminLocale::switchUrl($code)"
            :color="$code === app()->getLocale() ? 'primary' : 'gray'"
            :weight="$code === app()->getLocale() ? 'semibold' : null"
            size="sm"
            hreflang="{{ $code }}"
            lang="{{ $code }}"
        >{{ $locale['name'] }}</x-filament::link>
    @endforeach
</nav>
