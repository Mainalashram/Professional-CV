<?php

namespace App\Filament\Resources\Experiences;

use App\Filament\Resources\Concerns\HasTranslatedLabels;
use App\Filament\Resources\Experiences\Pages\ManageExperiences;
use App\Filament\Support\ContentTable;
use App\Filament\Support\Period;
use App\Filament\Support\Translated;
use App\Models\Experience;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Experience in the panel: the form of one job, and the list of all.
 * قسم الخبرات في اللوحة: نموذج الوظيفة الواحدة وقائمة كل الوظائف
 */
class ExperienceResource extends Resource
{
    use HasTranslatedLabels;

    protected static ?string $model = Experience::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Translated::tabs(fn (string $locale, bool $isDefault) => [
                TextInput::make("role.{$locale}")->required($isDefault)->maxLength(255)->placeholder(__('admin.placeholders.role')),
                TextInput::make("company.{$locale}")->maxLength(255)->placeholder(__('admin.placeholders.company')),
                Translated::richText("description.{$locale}"),
            ]),
            Period::fields(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return ContentTable::configure($table, [
            TextColumn::make('role')->searchable(query: Translated::search('role', 'company')),
            TextColumn::make('company'),
            Period::column(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageExperiences::route('/'),
        ];
    }
}
