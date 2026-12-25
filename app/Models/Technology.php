<?php

namespace App\Models;

use App\Models\Concerns\Listable;
use Illuminate\Database\Eloquent\Model;

/**
 * A technology with its logo. The icon is the name of a file in resources/svg/brands.
 * تقنية مع شعارها، ويُحفظ من الشعار اسم ملفه فقط
 */
class Technology extends Model
{
    use Listable;

    protected $fillable = ['name', 'icon', 'is_visible', 'sort_order'];
}
