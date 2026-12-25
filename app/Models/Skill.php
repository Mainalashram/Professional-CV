<?php

namespace App\Models;

use App\Models\Concerns\HasTranslatedAttributes;
use App\Models\Concerns\Listable;
use Illuminate\Database\Eloquent\Model;

/**
 * Level is a percentage; without one, the skill shows as a name only.
 * مهارة ومستواها نسبة مئوية، وبدون النسبة يظهر الاسم فقط
 */
class Skill extends Model
{
    use HasTranslatedAttributes, Listable;

    protected $fillable = ['name', 'level', 'is_visible', 'sort_order'];

    public array $translatable = ['name'];

    protected function casts(): array
    {
        return ['level' => 'integer'];
    }
}
