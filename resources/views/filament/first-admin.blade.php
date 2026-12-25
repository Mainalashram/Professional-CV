{{--
    A note above the panel's login form while no account exists yet. Shown on the developer's computer only.
    تنبيه فوق نموذج الدخول إلى لوحة التحكم عندما لا يوجد أي حساب، ويظهر على جهاز المطوّر فقط

    Used in / يُستخدم في: app/Providers/Filament/AdminPanelProvider.php
--}}
<x-filament::callout icon="heroicon-o-key" color="info" :heading="__('admin.first_admin.title')">
    <x-slot:description>
        {{ __('admin.first_admin.text') }}
        <code dir="ltr" style="display: block; margin-top: 0.5rem">php artisan app:create-admin</code>
    </x-slot:description>
</x-filament::callout>
