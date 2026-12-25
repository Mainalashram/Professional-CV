<?php

namespace App\Filament\Support;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;

/**
 * The start and end years shared by experience and education.
 * سنة البداية وسنة النهاية، مشتركتان بين الخبرة والتعليم
 */
final class Period
{
    /**
     * Whoever leaves the start empty shows only the year it ended in, such as the year of graduation.
     * إذا تُركت البداية فارغة تظهر سنة النهاية فقط، مثل سنة التخرج
     */
    public static function fields(bool $startRequired = true): Grid
    {
        $year = fn (string $name) => TextInput::make($name)->integer()->minValue(1950)->maxValue(now()->year + 10);

        return Grid::make(2)->columnSpanFull()->schema([
            $year('start_year')
                ->required(fn (Get $get): bool => $startRequired || blank($get('end_year')))
                ->placeholder(__('admin.placeholders.start_year'))
                ->helperText($startRequired ? null : __('admin.help.start_year')),
            $year('end_year')
                ->gte(fn (Get $get): ?string => filled($get('start_year')) ? 'start_year' : null)
                ->placeholder(__('admin.placeholders.end_year')),
        ]);
    }

    public static function column(): TextColumn
    {
        return TextColumn::make('period')->state(fn (Model $record): string => $record->period());
    }
}
