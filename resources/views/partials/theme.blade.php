{{--
    The colours chosen in the site settings, and the light or dark mode.
    الألوان المختارة في إعدادات الموقع، والوضع الفاتح أو الداكن

    Used in / يُستخدم في: components/layout
--}}
@use('App\Support\Theme')
@use('Illuminate\Support\Facades\Vite')

<style nonce="{{ Vite::cspNonce() }}">:root{@foreach (Theme::variables() as $name => $value){{ $name }}:{{ $value }};@endforeach}</style>
{{-- Runs before the first paint, so a dark page never flashes white. The key is the admin panel's.
     يعمل قبل رسم الصفحة، فلا تظهر بيضاء للحظة في الوضع الداكن --}}
<script nonce="{{ Vite::cspNonce() }}">
    (() => {
        const mode = localStorage.getItem('filament:theme:mode') ?? 'system';
        const dark = mode === 'dark' || (mode === 'system' && matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.dataset.theme = dark ? 'dark' : 'light';
    })();
</script>
