<?php

namespace App\Models;

use App\Enums\Device;
use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasTranslatedAttributes;
use App\Models\Concerns\Listable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * A project of the CV, with a cover picture and screenshots of each device.
 * مشروع في السيرة، مع صورة غلاف وصور لكل جهاز
 */
class Project extends Model
{
    use HasImages, HasTranslatedAttributes, Listable;

    protected $fillable = [
        'title', 'description', 'tags', 'cover_image', 'live_url', 'source_url', 'source_label', 'note',
        'is_featured', 'is_visible', 'sort_order',
    ];

    public array $translatable = ['title', 'description', 'tags', 'source_label', 'note'];

    protected array $imageAttributes = ['cover_image'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean'];
    }

    protected static function booted(): void
    {
        // The database would remove the rows by itself, but not their files.
        // قاعدة البيانات تحذف الصفوف وحدها، لكنها لا تحذف ملفات الصور
        static::deleting(fn (self $project) => $project->images->each->delete());
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Screenshots grouped by the device they were taken on, in the order the site shows the devices.
     * صور المشروع مجمّعة حسب الجهاز، بالترتيب الذي يعرضه الموقع
     *
     * @return Collection<string, Collection<int, ProjectImage>>
     */
    public function screens(): Collection
    {
        return collect(Device::cases())
            ->mapWithKeys(fn (Device $device) => [$device->value => $this->images->where('device', $device)->values()])
            ->filter(fn (Collection $images) => $images->isNotEmpty());
    }

    /**
     * The picture that stands for the project in a list.
     * الصورة التي تمثّل المشروع في القائمة
     */
    protected function preview(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->cover_image ?? $this->screens()->first()?->first()->path);
    }

    /**
     * Makes the given pictures, in their order, the only ones of a device.
     * يجعل الصور المعطاة بترتيبها هي الصور الوحيدة للجهاز
     *
     * @param  list<string>  $paths
     */
    public function syncScreens(Device $device, array $paths): void
    {
        $this->images()->where('device', $device)->whereNotIn('path', $paths)->get()->each->delete();

        foreach (array_values($paths) as $index => $path) {
            $this->images()->updateOrCreate(['device' => $device, 'path' => $path], ['sort_order' => $index + 1]);
        }

        $this->unsetRelation('images');
    }
}
