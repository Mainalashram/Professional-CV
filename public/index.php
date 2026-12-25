<?php

// The only door of the site: every page starts here, and the browser reaches no file outside this folder.
// الباب الوحيد للموقع: كل صفحة تبدأ من هنا، ولا يصل المتصفح إلى أي ملف خارج هذا المجلد

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
// إذا كان الموقع في وضع الصيانة تظهر صفحة الصيانة
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
// تجهيز المكتبات
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
// تشغيل لارافيل والرد على الطلب
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
