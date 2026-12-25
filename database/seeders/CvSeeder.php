<?php

namespace Database\Seeders;

use App\Enums\Device;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SpokenLanguage;
use App\Models\Technology;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

/**
 * Fills an empty database with the CV in data/cv.php. Content that is already there is never touched,
 * so running it again cannot undo what was edited in the panel.
 * يملأ قاعدة بيانات فارغة بمحتوى السيرة، ولا يلمس المحتوى الموجود
 * فتشغيله مرة ثانية لا يلغي ما عُدّل من اللوحة
 */
class CvSeeder extends Seeder
{
    private const DISK = 'public';

    public function __construct(private ImageService $images) {}

    public function run(): void
    {
        if (SiteSetting::query()->exists()) {
            $this->command?->warn('The site already has content. Nothing was changed.');

            return;
        }

        $cv = require __DIR__.'/data/cv.php';

        SiteSetting::query()->create([
            ...$cv['settings'],
            'photo' => $this->image($cv['settings']['photo'], 'settings'),
            'favicon' => $this->file($cv['settings']['favicon'], 'settings'),
            'og_image' => $this->file($cv['settings']['og_image'], 'settings'),
        ]);

        foreach ($cv['projects'] as $project) {
            $created = Project::query()->create([...Arr::except($project, 'images'), 'cover_image' => $this->image($project['cover_image'] ?? null, 'projects')]);

            foreach ($project['images'] ?? [] as $device => $assets) {
                $created->syncScreens(Device::from($device), array_map(fn (string $asset) => $this->image($asset, 'projects'), $assets));
            }
        }

        foreach ($cv['education'] as $degree) {
            Education::query()->create([...$degree, 'logo' => $this->image($degree['logo'] ?? null, 'education')]);
        }

        foreach ($cv['certificates'] as $certificate) {
            Certificate::query()->create([...$certificate, 'file' => $this->file($certificate['file'] ?? null, 'certificates')]);
        }

        array_map(fn (array $experience) => Experience::query()->create($experience), $cv['experiences']);
        array_map(fn (array $technology) => Technology::query()->create($technology), $cv['technologies']);
        array_map(fn (array $skill) => Skill::query()->create($skill), $cv['skills']);
        array_map(fn (array $language) => SpokenLanguage::query()->create($language), $cv['languages']);
    }

    /**
     * Runs a picture through the same conversion as an upload in the panel.
     * الصورة تمر على التحويل نفسه الذي تمر به الصور المرفوعة من اللوحة
     */
    private function image(?string $asset, string $folder): ?string
    {
        return $asset ? dirname($this->images->store(new UploadedFile(self::asset($asset), $asset), $folder)['large']) : null;
    }

    /**
     * Copies a file as it is, such as a certificate.
     * ينسخ الملف كما هو، مثل ملف الشهادة
     */
    private function file(?string $asset, string $folder): ?string
    {
        if ($asset === null) {
            return null;
        }

        Storage::disk(self::DISK)->put($path = "{$folder}/{$asset}", file_get_contents(self::asset($asset)));

        return $path;
    }

    /**
     * The pictures and files of the first content are in database/seeders/assets.
     * صور المحتوى الأول وملفاته موجودة في مجلد بجانب هذا الملف
     */
    private static function asset(string $name): string
    {
        return __DIR__."/assets/{$name}";
    }
}
