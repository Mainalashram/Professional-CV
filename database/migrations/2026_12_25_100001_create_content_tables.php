<?php

// The lists of the CV, one table for each. A json column holds a text in every language.
// قوائم السيرة، ولكل قائمة جدول، والأعمدة المترجمة تحفظ النص بكل اللغات

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Projects
        // المشاريع
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->json('description')->nullable();
            $table->json('tags')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('live_url')->nullable();
            $table->string('source_url')->nullable();
            $table->json('source_label')->nullable();
            $table->json('note')->nullable();
            $table->boolean('is_featured')->default(true);
            $this->listing($table);
        });

        // Screenshots of the projects, for each device. They are deleted together with their project.
        // صور المشاريع لكل جهاز، وتُحذف مع مشروعها
        Schema::create('project_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('device', 10);
            $table->string('path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Jobs. Without an end year a job is still going on.
        // الوظائف، وبدون سنة نهاية تكون الوظيفة مستمرة
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->json('role');
            $table->json('company')->nullable();
            $table->json('description')->nullable();
            $table->unsignedSmallInteger('start_year');
            $table->unsignedSmallInteger('end_year')->nullable();
            $this->listing($table);
        });

        // Degrees. An end year alone is the year of graduation.
        // الشهادات الدراسية، وسنة النهاية وحدها هي سنة التخرج
        Schema::create('education', function (Blueprint $table) {
            $table->id();
            $table->json('degree');
            $table->json('institution')->nullable();
            $table->json('location')->nullable();
            $table->json('details')->nullable();
            $table->string('logo')->nullable();
            $table->unsignedSmallInteger('start_year')->nullable();
            $table->unsignedSmallInteger('end_year')->nullable();
            $this->listing($table);
        });

        // Certificates and courses, each with its file.
        // الشهادات والدورات، ومع كل واحدة ملفها
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->json('issuer')->nullable();
            $table->json('description')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('file')->nullable();
            $this->listing($table);
        });

        // Technologies, each with the name of its logo.
        // التقنيات، ومع كل واحدة اسم شعارها
        Schema::create('technologies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('icon')->nullable();
            $this->listing($table);
        });

        // Skills. The level is a percentage.
        // المهارات، والمستوى نسبة مئوية
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->unsignedTinyInteger('level')->nullable();
            $this->listing($table);
        });

        // Spoken languages
        // اللغات التي يتكلمها صاحب السيرة
        Schema::create('spoken_languages', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->json('level')->nullable();
            $this->listing($table);
        });
    }

    public function down(): void
    {
        foreach (['project_images', 'projects', 'experiences', 'education', 'certificates', 'technologies', 'skills', 'spoken_languages'] as $table) {
            Schema::dropIfExists($table);
        }
    }

    /**
     * Every list is ordered by dragging and shown or hidden with a switch in the panel.
     * كل قائمة تُرتب بالسحب، ولكل عنصر مفتاح يظهره أو يخفيه
     */
    private function listing(Blueprint $table): void
    {
        $table->boolean('is_visible')->default(true);
        $table->unsignedInteger('sort_order')->default(0);
        $table->timestamps();
    }
};
