<?php

// Classes that prepare the site on each request: the general rules, then the admin panel.
// ملفات تجهّز الموقع مع كل طلب: القواعد العامة، ثم لوحة التحكم

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
];
