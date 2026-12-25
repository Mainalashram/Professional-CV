<?php

// Starts Laravel: where the routes are, what runs on every request, and how errors are handled.
// نقطة تشغيل لارافيل: أين ملف الروابط، وما الذي يعمل مع كل طلب، وكيف تُعالج الأخطاء

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        // A page that only says the site is running, for monitoring services.
        // صفحة تقول فقط إن الموقع يعمل، لخدمات المراقبة
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Security headers on every page.
        // ترويسات الحماية على كل صفحة
        $middleware->web(append: [SecurityHeaders::class]);

        // Filament serves the admin login here.
        // من لم يسجّل الدخول يُنقل إلى صفحة الدخول هذه
        $middleware->redirectGuestsTo('/admin/login');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
