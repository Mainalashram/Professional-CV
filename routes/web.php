<?php

// Every address of the site and the code that answers it. The panel adds its own addresses under /admin.
// كل روابط الموقع والكود الذي يجيب على كل رابط، أما روابط لوحة التحكم فتضيفها اللوحة بنفسها

use App\Http\Controllers\Admin\DatabaseExportController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

// For search engines: the list of pages, and what they may visit.
// لمحركات البحث: قائمة الصفحات، وما المسموح زيارته
Route::get('sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('robots.txt', [SitemapController::class, 'robots']);

// The address without a language sends visitors to theirs.
// الرابط بدون لغة ينقل الزائر إلى لغته
Route::get('/', [CvController::class, 'chooseLocale']);

// Addresses of the first version of the site.
// روابط النسخة الأولى من الموقع، وتنقل الزائر إلى الروابط الجديدة
Route::permanentRedirect('cv/en', '/en');
Route::permanentRedirect('cv/tr', '/tr');

// The site in each language: /ar, /en and /tr.
// الموقع بكل لغة، ولغة الصفحة تُقرأ من الرابط
Route::prefix('{locale}')
    ->whereIn('locale', array_keys(config('app.locales')))
    ->middleware(SetLocale::class)
    ->group(function () {
        // The home page, the CV file and the contact form.
        // الصفحة الرئيسية وملف السيرة ونموذج التواصل
        Route::get('/', [CvController::class, 'show'])->name('home');
        Route::get('cv', [CvController::class, 'download'])->name('cv');
        Route::post('messages', [MessageController::class, 'store'])
            ->middleware('throttle:messages')
            ->name('messages.store');
    });

// The copy of the database: for the owner only, 6 times a minute at most.
// تنزيل نسخة من قاعدة البيانات، لصاحب الموقع فقط، وست مرات في الدقيقة كحد أقصى
Route::get('admin/database-export', DatabaseExportController::class)
    ->middleware(['auth', 'can:export-database', 'throttle:6,1'])
    ->name('admin.database-export');
