<?php

namespace App\Filament\Resources\Concerns;

use Illuminate\Support\Str;

/**
 * Shows a one-line explanation of the section under the page title.
 * يعرض سطرًا يشرح القسم تحت عنوان الصفحة
 */
trait HasResourceDescription
{
    public function getSubheading(): ?string
    {
        return __('admin.descriptions.'.Str::snake(class_basename(static::getResource()::getModel())));
    }
}
