<?php

namespace App\Models;

use App\Enums\Device;
use App\Models\Concerns\HasImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One screenshot of a project on one device.
 * صورة واحدة من المشروع على جهاز واحد
 */
class ProjectImage extends Model
{
    use HasImages;

    protected $fillable = ['device', 'path', 'sort_order'];

    protected array $imageAttributes = ['path'];

    protected function casts(): array
    {
        return ['device' => Device::class, 'sort_order' => 'integer'];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
