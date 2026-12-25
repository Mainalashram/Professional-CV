<?php

// Uploaded pictures: three sizes, light files, transparency, and no hidden information.
// الصور المرفوعة: ثلاثة مقاسات وملفات خفيفة مع الشفافية، وبدون معلومات مخفية

use App\Services\ImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

/**
 * A detailed picture, because a plain one compresses to nothing in any format.
 * صورة كثيرة التفاصيل، لأن الصورة البسيطة تصغر بأي صيغة
 */
function photograph(int $width, int $height): UploadedFile
{
    mt_srand(7);
    $image = imagecreatetruecolor($width, $height);
    for ($i = 0; $i < 4000; $i++) {
        imagefilledellipse($image, mt_rand(0, $width), mt_rand(0, $height), mt_rand(20, 300), mt_rand(20, 300),
            imagecolorallocatealpha($image, mt_rand(0, 255), mt_rand(0, 255), mt_rand(0, 255), 60));
    }

    $path = tempnam(sys_get_temp_dir(), 'photo');
    imagejpeg($image, $path, 95);

    return new UploadedFile($path, 'photo.jpg', 'image/jpeg', null, true);
}

it('converts a large photo into three light WebP sizes', function () {
    $upload = photograph(3600, 2400);
    $paths = app(ImageService::class)->store($upload, 'projects');

    foreach (['thumb' => 480, 'medium' => 1000, 'large' => 1920] as $size => $width) {
        $info = getimagesizefromstring(Storage::disk('public')->get($paths[$size]));

        expect($paths[$size])->toEndWith("/{$size}.webp")
            ->and($info['mime'])->toBe('image/webp')
            ->and($info[0])->toBe($width)
            ->and($info[1])->toEqualWithDelta($width * 2 / 3, 1);
    }

    expect(Storage::disk('public')->size($paths['large']))->toBeLessThan($upload->getSize() / 4);
});

it('never enlarges a small picture', function () {
    $paths = app(ImageService::class)->store(UploadedFile::fake()->image('logo.png', 300, 200), 'education');

    expect(getimagesizefromstring(Storage::disk('public')->get($paths['large']))[0])->toBe(300);
});

it('keeps transparency', function () {
    $image = imagecreatetruecolor(200, 200);
    imagesavealpha($image, true);
    imagefill($image, 0, 0, imagecolorallocatealpha($image, 0, 0, 0, 127));
    imagepng($image, $path = tempnam(sys_get_temp_dir(), 'logo'));

    $paths = app(ImageService::class)->store(new UploadedFile($path, 'logo.png', 'image/png', null, true), 'education');
    $converted = imagecreatefromstring(Storage::disk('public')->get($paths['thumb']));

    expect(imagecolorat($converted, 5, 5) >> 24 & 127)->toBe(127);
});

it('leaves the place a photo was taken out of the published file', function () {
    $jpeg = file_get_contents(photograph(600, 400)->getRealPath());
    $exif = "Exif\0\0"."II*\0\x08\0\0\0\x01\0\x0f\x01\x02\0\x10\0\0\0\x1a\0\0\0\0\0\0\0"."SecretCameraName\0";
    $withExif = substr($jpeg, 0, 2)."\xFF\xE1".pack('n', strlen($exif) + 2).$exif.substr($jpeg, 2);
    file_put_contents($path = tempnam(sys_get_temp_dir(), 'exif'), $withExif);
    expect(exif_read_data($path)['Make'])->toBe('SecretCameraName');

    $paths = app(ImageService::class)->store(new UploadedFile($path, 'photo.jpg', 'image/jpeg', null, true), 'projects');

    expect(Storage::disk('public')->get($paths['large']))->not->toContain('SecretCameraName')->not->toContain('EXIF');
})->skip(fn () => ! function_exists('exif_read_data'), 'Needs the exif extension');
