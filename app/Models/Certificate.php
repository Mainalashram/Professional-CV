<?php

namespace App\Models;

use App\Models\Concerns\HasTranslatedAttributes;
use App\Models\Concerns\Listable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * A certificate or a course, with a file that visitors can open.
 * شهادة أو دورة، مع ملف يستطيع الزائر فتحه
 */
class Certificate extends Model
{
    use HasTranslatedAttributes, Listable;

    public const DISK = 'public';

    protected $fillable = ['title', 'issuer', 'description', 'year', 'file', 'is_visible', 'sort_order'];

    public array $translatable = ['title', 'issuer', 'description'];

    protected function casts(): array
    {
        return ['year' => 'integer'];
    }

    protected static function booted(): void
    {
        // The file leaves the disk when another one replaces it or the certificate is deleted.
        // يُحذف الملف من القرص عند استبداله أو عند حذف الشهادة
        static::updated(function (self $certificate) {
            if ($certificate->wasChanged('file') && filled($old = $certificate->getOriginal('file'))) {
                Storage::disk(self::DISK)->delete($old);
            }
        });

        static::deleted(function (self $certificate) {
            if (filled($certificate->file)) {
                Storage::disk(self::DISK)->delete($certificate->file);
            }
        });
    }

    public function fileUrl(): ?string
    {
        return filled($this->file) ? Storage::disk(self::DISK)->url($this->file) : null;
    }
}
