<?php

// One row with everything about the site and its owner. A json column holds a text in every language.
// صف واحد فيه كل ما يخص الموقع وصاحبه، والأعمدة المترجمة تحفظ النص بكل اللغات

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->json('name')->nullable();
            $table->json('headline')->nullable();
            $table->json('intro')->nullable();
            $table->json('about')->nullable();
            $table->json('location')->nullable();
            $table->string('brand')->nullable();
            $table->string('photo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('primary_color', 7)->default('#10b981');
            $table->string('ink_color', 7)->default('#0d1117');
            $table->string('paper_color', 7)->default('#ffffff');
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('github_username', 39)->nullable();
            $table->json('social_links')->nullable();
            $table->json('cv_files')->nullable();
            $table->json('seo_title')->nullable();
            $table->json('seo_description')->nullable();
            $table->string('og_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
