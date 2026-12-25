<?php

namespace App\Filament\Resources\Concerns;

use Illuminate\Support\Str;

/**
 * Names a section in the language of the panel. The name of the model leads to the text in the language file.
 * اسم القسم بلغة اللوحة، ويُؤخذ من ملف اللغة حسب اسم الموديل
 */
trait HasTranslatedLabels
{
    public static function getModelLabel(): string
    {
        return __('admin.resources.'.static::labelKey().'.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.'.static::labelKey().'.plural');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('admin.nav.content');
    }

    private static function labelKey(): string
    {
        return Str::snake(class_basename(static::getModel()));
    }
}
