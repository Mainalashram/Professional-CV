<?php

namespace App\Filament\Support;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

/**
 * The table that all content lists of the panel share.
 * الجدول المشترك بين كل قوائم المحتوى في اللوحة
 */
final class ContentTable
{
    /**
     * A list that is ordered by dragging, with a switch to show or hide each item on the site.
     * قائمة تُرتب بالسحب، ومع كل عنصر مفتاح يظهره أو يخفيه في الموقع
     *
     * @param  array<Column>  $columns
     */
    public static function configure(Table $table, array $columns): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->paginated(false)
            ->columns([...$columns, ToggleColumn::make('is_visible')])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
