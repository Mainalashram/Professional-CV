<?php

namespace App\Filament\Resources\SpokenLanguages;

use App\Filament\Resources\Concerns\HasTranslatedLabels;
use App\Filament\Resources\SpokenLanguages\Pages\ManageSpokenLanguages;
use App\Filament\Support\ContentTable;
use App\Filament\Support\Translated;
use App\Models\SpokenLanguage;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Spoken languages in the panel: the form of one, and the list of all.
 * قسم اللغات في اللوحة: نموذج اللغة الواحدة وقائمة كل اللغات
 */
class SpokenLanguageResource extends Resource
{
    use HasTranslatedLabels;

    protected static ?string $model = SpokenLanguage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLanguage;

    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Translated::tabs(fn (string $locale, bool $isDefault) => [
                TextInput::make("name.{$locale}")->required($isDefault)->maxLength(255)->placeholder(__('admin.placeholders.language')),
                TextInput::make("level.{$locale}")->maxLength(255)->placeholder(__('admin.placeholders.language_level'))->label(__('admin.fields.language_level')),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return ContentTable::configure($table, [
            TextColumn::make('name')->searchable(query: Translated::search('name')),
            TextColumn::make('level')->label(__('admin.fields.language_level'))->placeholder('—'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSpokenLanguages::route('/'),
        ];
    }
}
