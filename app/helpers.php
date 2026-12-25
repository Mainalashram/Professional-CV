<?php

// Small functions that work everywhere, Blade files included. Composer loads this file.
// دوال صغيرة تعمل في كل مكان، حتى داخل ملفات العرض

use App\Models\SiteSetting;

if (! function_exists('setting')) {
    /**
     * One value of the site settings, such as setting('email'). The default is used when it is not set.
     * قيمة واحدة من إعدادات الموقع، وإذا لم تكن موجودة تُستخدم القيمة البديلة
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return SiteSetting::current()?->{$key} ?? $default;
    }
}
