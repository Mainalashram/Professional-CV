<?php

namespace App\Filament\Resources\Concerns;

use Filament\Actions\CreateAction;

/**
 * The "add" button and the explanation shown over a content list.
 * زر الإضافة والشرح اللذان يظهران فوق قائمة المحتوى
 */
trait ManagesContent
{
    use HasResourceDescription;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
