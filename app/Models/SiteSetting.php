<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasTranslatedAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * One row holding everything about the site and its owner that is not a list.
 * صف واحد يحفظ كل ما يخص الموقع وصاحبه، ما عدا القوائم مثل المشاريع
 */
class SiteSetting extends Model
{
    use HasImages, HasTranslatedAttributes;

    public const DISK = 'public';

    private const FILE_ATTRIBUTES = ['favicon', 'og_image'];

    private const CACHE_KEY = 'site_settings';

    protected $fillable = [
        'name', 'headline', 'intro', 'about', 'location', 'brand', 'photo', 'favicon',
        'primary_color', 'ink_color', 'paper_color', 'email', 'phone', 'whatsapp', 'github_username', 'social_links',
        'cv_files', 'seo_title', 'seo_description', 'og_image',
    ];

    public array $translatable = ['name', 'headline', 'intro', 'about', 'location', 'seo_title', 'seo_description'];

    protected array $imageAttributes = ['photo'];

    // The colours until others are chosen in the panel.
    // الألوان إلى أن تُختار غيرها من اللوحة
    protected $attributes = [
        'primary_color' => '#10b981',
        'ink_color' => '#0d1117',
        'paper_color' => '#ffffff',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'cv_files' => 'array',
        ];
    }

    protected static function booted(): void
    {
        // current() keeps a copy, so it is thrown away here and a change shows on the site at once.
        // تُحذف النسخة المؤقتة بعد كل حفظ، فيظهر التعديل في الموقع فورًا
        static::saved(fn () => Cache::memo()->forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::memo()->forget(self::CACHE_KEY));

        // Files that were replaced leave the disk.
        // الملفات المستبدلة تُحذف من القرص
        static::updated(function (self $settings) {
            $replaced = array_diff(self::files($settings->getOriginal()), self::files($settings->getAttributes()));

            self::disk()->delete(array_values($replaced));
        });
    }

    /**
     * The settings, or null before any content is added. The database is asked once, then a copy is kept.
     * إعدادات الموقع، تُقرأ من قاعدة البيانات مرة واحدة ثم تُحفظ نسخة منها
     */
    public static function current(): ?self
    {
        // Raw attributes are cached because the cache store refuses to unserialize objects.
        // تُحفظ القيم وليس الكائن، لأن الذاكرة المؤقتة ترفض الكائنات
        $attributes = Cache::memo()->rememberForever(self::CACHE_KEY, fn () => static::query()->first()?->getAttributes());

        return $attributes ? (new static)->newFromBuilder($attributes) : null;
    }

    public function whatsappUrl(): ?string
    {
        $number = preg_replace('/\D/', '', (string) $this->whatsapp);

        return $number ? "https://wa.me/{$number}" : null;
    }

    public function githubUrl(): ?string
    {
        return filled($this->github_username) ? "https://github.com/{$this->github_username}" : null;
    }

    public function fileUrl(string $attribute): ?string
    {
        return filled($path = $this->getAttribute($attribute)) ? self::disk()->url($path) : null;
    }

    /**
     * The CV file in the given language.
     * ملف السيرة باللغة المطلوبة
     */
    public function cvFile(string $locale): ?string
    {
        $path = $this->cv_files[$locale] ?? null;

        return filled($path) && self::disk()->exists($path) ? $path : null;
    }

    /**
     * Paths of the uploaded files in a set of attributes, raw or cast.
     * مسارات الملفات المرفوعة الموجودة في الإعدادات
     *
     * @return list<string>
     */
    private static function files(array $attributes): array
    {
        $cvFiles = $attributes['cv_files'] ?? [];

        return array_values(array_filter([
            ...array_map(fn (string $attribute) => $attributes[$attribute] ?? null, self::FILE_ATTRIBUTES),
            ...array_values(is_string($cvFiles) ? (json_decode($cvFiles, true) ?? []) : $cvFiles),
        ]));
    }

    public static function disk(): FilesystemAdapter
    {
        /** @var FilesystemAdapter */
        return Storage::disk(self::DISK);
    }
}
