<?php

namespace App\Filament\Tables\Columns;

use App\Services\ImageService;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Database\Eloquent\Model;

/**
 * Shows the thumbnail of an image column that holds an ImageService directory.
 * عمود يعرض الصورة المصغّرة داخل الجدول
 */
class ThumbnailColumn extends ImageColumn
{
    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->state(fn (Model $record): ?string => filled($directory = $record->getAttribute($this->getName()))
                ? app(ImageService::class)->urls($directory)['thumb']
                : null)
            ->imageHeight(48);
    }
}
