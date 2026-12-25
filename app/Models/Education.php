<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasPeriod;
use App\Models\Concerns\HasTranslatedAttributes;
use App\Models\Concerns\Listable;
use Illuminate\Database\Eloquent\Model;

/**
 * A degree: university, place, years and logo.
 * شهادة دراسية: الجامعة والمكان والسنوات والشعار
 */
class Education extends Model
{
    use HasImages, HasTranslatedAttributes, Listable;
    use HasPeriod {
        period as private years;
    }

    protected $table = 'education';

    protected $fillable = ['degree', 'institution', 'location', 'details', 'logo', 'start_year', 'end_year', 'is_visible', 'sort_order'];

    public array $translatable = ['degree', 'institution', 'location', 'details'];

    protected array $imageAttributes = ['logo'];

    /**
     * A year that stands alone is the year of graduation, and says so.
     * السنة التي تقف وحدها هي سنة التخرج، ويُكتب ذلك بجانبها
     */
    public function period(): string
    {
        return $this->start_year === null && $this->end_year !== null
            ? __('site.graduated', ['year' => $this->end_year])
            : $this->years();
    }
}
