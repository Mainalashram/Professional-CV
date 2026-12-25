<?php

namespace App\Services;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

/**
 * Turns every uploaded picture into three light WebP files, and deletes them when it is removed.
 * يحوّل كل صورة مرفوعة إلى ثلاثة ملفات خفيفة، ويحذفها عند إزالة الصورة
 */
class ImageService
{
    /**
     * Widths in pixels. The browser picks the one that fits the screen.
     * العرض بالبكسل، والمتصفح يختار المقاس المناسب للشاشة
     */
    public const SIZES = ['thumb' => 480, 'medium' => 1000, 'large' => 1920];

    /**
     * From 1 to 100: a higher number is sharper and heavier.
     * الجودة من مئة، والرقم الأعلى أوضح وأثقل
     */
    private const QUALITY = 82;

    public const DISK = 'public';

    /**
     * Converts the upload to WebP in every size, without upscaling.
     * يحوّل الصورة إلى الصيغة الخفيفة بكل المقاسات، ولا يكبّر الصورة الصغيرة
     *
     * @return array{thumb: string, medium: string, large: string}
     */
    public function store(UploadedFile $file, string $folder): array
    {
        // strip removes hidden data, such as the place a photo was taken.
        // تُحذف المعلومات المخفية، مثل مكان التقاط الصورة
        $image = ImageManager::usingDriver(Driver::class, strip: true)->decodePath($file->getRealPath());
        $directory = $folder.'/'.Str::ulid();
        $paths = [];

        // Largest first, so each smaller size is scaled from the previous one instead of the full original.
        // من الأكبر إلى الأصغر، فكل مقاس يُصنع من الذي قبله وليس من الأصل الكبير
        foreach (array_reverse(self::SIZES, true) as $size => $width) {
            $paths[$size] = "{$directory}/{$size}.webp";

            $this->disk()->put(
                $paths[$size],
                $image->scaleDown(width: $width)->encode(new WebpEncoder(self::QUALITY))->toString(),
            );
        }

        return array_reverse($paths, true);
    }

    /**
     * The addresses of a stored picture.
     * روابط الصورة المحفوظة بكل المقاسات
     *
     * @return array{thumb: string, medium: string, large: string}
     */
    public function urls(string $directory): array
    {
        $urls = [];

        foreach (array_keys(self::SIZES) as $size) {
            $urls[$size] = $this->disk()->url("{$directory}/{$size}.webp");
        }

        return $urls;
    }

    /**
     * Deletes a picture in all its sizes.
     * يحذف الصورة بكل مقاساتها
     */
    public function delete(?string $directory): void
    {
        if (filled($directory)) {
            $this->disk()->deleteDirectory($directory);
        }
    }

    private function disk(): FilesystemAdapter
    {
        /** @var FilesystemAdapter */
        return Storage::disk(self::DISK);
    }
}
