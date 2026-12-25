<?php

namespace App\Filament\Forms\Components;

use App\Services\ImageService;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * Stores each upload through ImageService, so the state holds the directory of its WebP sizes
 * instead of a file path. Old directories are removed by the models, never by the field.
 * خانة رفع الصور: كل صورة تمر على خدمة الصور، ويُحفظ مجلد مقاساتها بدل مسار ملف واحد
 * والمجلدات القديمة يحذفها الموديل وليس هذه الخانة
 */
class ImageUpload extends FileUpload
{
    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(10240)
            ->disk(ImageService::DISK)
            ->fetchFileInformation(false)
            ->placeholder(fn (): string => __('admin.placeholders.image'))
            ->saveUploadedFileUsing(fn (self $component, TemporaryUploadedFile $file): string => dirname(
                app(ImageService::class)->store($file, $component->getDirectory())['large'],
            ))
            ->getUploadedFileUsing(fn (string $file): array => [
                'name' => basename($file).'.webp',
                'size' => 0,
                'type' => 'image/webp',
                'url' => app(ImageService::class)->urls($file)['thumb'],
            ])
            ->deleteUploadedFileUsing(null);
    }
}
