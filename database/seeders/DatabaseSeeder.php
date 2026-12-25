<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * php artisan db:seed starts here.
 * من هنا يبدأ أمر تعبئة قاعدة البيانات
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CvSeeder::class);
    }
}
