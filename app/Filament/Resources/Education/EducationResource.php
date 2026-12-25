<?php

namespace App\Filament\Resources\Education;

use App\Filament\Forms\Components\ImageUpload;
use App\Filament\Resources\Concerns\HasTranslatedLabels;
use App\Filament\Resources\Education\Pages\ManageEducation;
use App\Filament\Support\ContentTable;
use App\Filament\Support\Period;
use App\Filament\Support\Translated;
use App\Filament\Tables\Columns\ThumbnailColumn;
use App\Models\Education;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Education in the panel: the form of one degree, and the list of all.
 * قسم التعليم في اللوحة: نموذج الشهادة الدراسية الواحدة وقائمة الكل
 */
class EducationResource extends Resource
{
    use HasTranslatedLabels;

    protected static ?string $model = Education::class;

    protected static ?string $slug = 'education';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Translated::tabs(fn (string $locale, bool $isDefault) => [
                TextInput::make("degree.{$locale}")->required($isDefault)->maxLength(255)->placeholder(__('admin.placeholders.degree')),
                TextInput::make("institution.{$locale}")->maxLength(255)->placeholder(__('admin.placeholders.institution')),
                TextInput::make("location.{$locale}")->maxLength(255)->placeholder(__('admin.placeholders.location')),
                Translated::richText("details.{$locale}"),
            ]),
            Period::fields(startRequired: false),
            ImageUpload::make('logo')->directory('education')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return ContentTable::configure($table, [
            ThumbnailColumn::make('logo'),
            TextColumn::make('degree')->searchable(query: Translated::search('degree', 'institution')),
            TextColumn::make('institution')->wrap(),
            Period::column(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageEducation::route('/'),
        ];
    }
}
