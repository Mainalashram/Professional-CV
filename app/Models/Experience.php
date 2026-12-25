<?php

namespace App\Models;

use App\Models\Concerns\HasPeriod;
use App\Models\Concerns\HasTranslatedAttributes;
use App\Models\Concerns\Listable;
use Illuminate\Database\Eloquent\Model;

/**
 * A job: role, company, years and tasks.
 * وظيفة: المسمّى والشركة والسنوات والمهام
 */
class Experience extends Model
{
    use HasPeriod, HasTranslatedAttributes, Listable;

    protected $fillable = ['role', 'company', 'description', 'start_year', 'end_year', 'is_visible', 'sort_order'];

    public array $translatable = ['role', 'company', 'description'];
}
