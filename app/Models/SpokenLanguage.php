<?php

namespace App\Models;

use App\Models\Concerns\HasTranslatedAttributes;
use App\Models\Concerns\Listable;
use Illuminate\Database\Eloquent\Model;

/**
 * A language the owner speaks, and how well.
 * لغة يتكلمها صاحب السيرة ومستواه فيها
 */
class SpokenLanguage extends Model
{
    use HasTranslatedAttributes, Listable;

    protected $fillable = ['name', 'level', 'is_visible', 'sort_order'];

    public array $translatable = ['name', 'level'];
}
