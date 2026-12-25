<?php

// What all tests share. Each one starts with an empty database in memory, so the real one is never touched.
// تجهيز مشترك لكل الاختبارات: كل اختبار يبدأ بقاعدة بيانات فارغة في الذاكرة، فلا تُلمس القاعدة الحقيقية

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/**
 * The owner of the site, without the pictures the seeder converts.
 * صاحب الموقع، بدون الصور التي يحوّلها ملف التعبئة
 */
function createSite(array $attributes = []): SiteSetting
{
    return SiteSetting::query()->create([
        'name' => ['ar' => 'معن الأشرم', 'en' => 'Main Alashram', 'tr' => 'Main Alashram'],
        'headline' => ['ar' => 'مهندس حاسوب', 'en' => 'Computer Engineer', 'tr' => 'Bilgisayar Mühendisi'],
        'intro' => ['ar' => 'شغوف ببناء تطبيقات الويب.', 'en' => 'Passionate about web applications.', 'tr' => 'Web uygulamalarına tutkulu.'],
        'email' => 'owner@example.com',
        'phone' => '+90 500 000 00 00',
        'whatsapp' => '905000000000',
        ...$attributes,
    ]);
}

/**
 * An account that may enter the panel.
 * حساب يستطيع دخول لوحة التحكم
 */
function createAdmin(): User
{
    $user = User::factory()->create();
    $user->forceFill(['is_admin' => true])->save();

    return $user;
}
