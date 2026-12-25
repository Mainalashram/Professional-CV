<?php

namespace App\Filament\Resources\Skills;

use App\Filament\Resources\Concerns\HasTranslatedLabels;
use App\Filament\Resources\Skills\Pages\ManageSkills;
use App\Filament\Support\ContentTable;
use App\Filament\Support\Translated;
use App\Models\Skill;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Skills in the panel: the form of one, and the list of all.
 * قسم المهارات في اللوحة: نموذج المهارة الواحدة وقائمة كل المهارات
 */
class SkillResource extends Resource
{
    use HasTranslatedLabels;

    protected static ?string $model = Skill::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Translated::tabs(fn (string $locale, bool $isDefault) => [
                TextInput::make("name.{$locale}")->required($isDefault)->maxLength(255)->placeholder(__('admin.placeholders.skill')),
            ]),
            TextInput::make('level')->integer()->minValue(1)->maxValue(100)->suffix('%')->helperText(__('admin.help.skill_level')),
        ]);
    }

    public static function table(Table $table): Table
    {
        return ContentTable::configure($table, [
            TextColumn::make('name')->searchable(query: Translated::search('name')),
            TextColumn::make('level')->suffix('%')->placeholder('—'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSkills::route('/'),
        ];
    }
}
