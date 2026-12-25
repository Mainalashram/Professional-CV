<?php

namespace App\Filament\Resources\Technologies;

use App\Filament\Resources\Concerns\HasTranslatedLabels;
use App\Filament\Resources\Technologies\Pages\ManageTechnologies;
use App\Filament\Support\ContentTable;
use App\Models\Technology;
use App\Support\BrandIcon;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Technologies in the panel: a name and a logo from resources/svg/brands.
 * قسم التقنيات في اللوحة: اسم التقنية وشعارها من مجلد الشعارات
 */
class TechnologyResource extends Resource
{
    use HasTranslatedLabels;

    protected static ?string $model = Technology::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCodeBracket;

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(60)->placeholder('Laravel'),
            Select::make('icon')->options(BrandIcon::options())->searchable()->placeholder(__('admin.placeholders.icon')),
        ]);
    }

    public static function table(Table $table): Table
    {
        return ContentTable::configure($table, [
            TextColumn::make('name')->searchable(),
            TextColumn::make('icon')->formatStateUsing(fn (string $state): string => BrandIcon::options()[$state] ?? $state)->placeholder('—'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTechnologies::route('/'),
        ];
    }
}
