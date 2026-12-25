<?php

namespace App\Filament\Resources\Projects;

use App\Enums\Device;
use App\Filament\Forms\Components\ImageUpload;
use App\Filament\Resources\Concerns\HasTranslatedLabels;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Filament\Support\ContentTable;
use App\Filament\Support\Translated;
use App\Filament\Tables\Columns\ThumbnailColumn;
use App\Models\Project;
use App\Models\Technology;
use BackedEnum;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Projects in the panel: texts in each language, links, pictures of each device and publishing.
 * قسم المشاريع في اللوحة: النصوص بكل لغة والروابط وصور كل جهاز وخيارات النشر
 */
class ProjectResource extends Resource
{
    use HasTranslatedLabels;

    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Translated::tabs(fn (string $locale, bool $isDefault) => [
                TextInput::make("title.{$locale}")->required($isDefault)->maxLength(255)->placeholder(__('admin.placeholders.project_title')),
                Translated::richText("description.{$locale}"),
                TagsInput::make("tags.{$locale}")
                    ->suggestions(fn () => Technology::query()->orderBy('sort_order')->pluck('name')->all())
                    ->placeholder(__('admin.placeholders.tags')),
                TextInput::make("source_label.{$locale}")->maxLength(120)->placeholder(__('admin.placeholders.source_label')),
                TextInput::make("note.{$locale}")->maxLength(120)->placeholder(__('admin.placeholders.note')),
            ]),

            Section::make(__('admin.sections.links'))->columnSpanFull()->schema([
                Grid::make(['default' => 1, 'md' => 2])->schema([
                    TextInput::make('live_url')->url()->maxLength(255)->placeholder('https://example.com'),
                    TextInput::make('source_url')->url()->maxLength(255)->placeholder('https://github.com/user/project'),
                ]),
            ]),

            Section::make(__('admin.sections.pictures'))->description(__('admin.help.pictures'))->columnSpanFull()->schema([
                ImageUpload::make('cover_image')->directory('projects')->helperText(__('admin.help.cover_image')),
                Grid::make(['default' => 1, 'lg' => 3])->schema(array_map(self::screens(...), Device::cases())),
            ]),

            Section::make(__('admin.sections.publishing'))->columnSpanFull()->schema([
                Grid::make(['default' => 1, 'md' => 2])->schema([
                    Toggle::make('is_featured')->default(true)->helperText(__('admin.help.is_featured')),
                    Toggle::make('is_visible')->default(true),
                ]),
            ]),
        ]);
    }

    /**
     * The screenshots of one device. They have a table of their own, so the field loads and saves them itself.
     * صور جهاز واحد، ولها جدول خاص بها، لذلك تقرؤها هذه الخانة وتحفظها بنفسها
     */
    private static function screens(Device $device): ImageUpload
    {
        return ImageUpload::make("screens.{$device->value}")
            ->label($device->label())
            ->directory('projects')
            ->multiple()
            ->reorderable()
            ->appendFiles()
            ->maxFiles(12)
            ->dehydrated(false)
            ->loadStateFromRelationshipsUsing(fn (ImageUpload $component, Project $record) => $component->state(
                $record->screens()->get($device->value)?->pluck('path')->all() ?? [],
            ))
            ->saveRelationshipsUsing(fn (Project $record, ?array $state) => $record->syncScreens($device, array_values($state ?? [])));
    }

    public static function table(Table $table): Table
    {
        return ContentTable::configure($table, [
            ThumbnailColumn::make('preview'),
            TextColumn::make('title')->searchable(query: Translated::search('title'))->wrap(),
            IconColumn::make('is_featured')->boolean(),
        ])->modifyQueryUsing(fn (Builder $query) => $query->with('images'))->filters([
            TernaryFilter::make('is_featured'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProjects::route('/'),
            'create' => CreateProject::route('/create'),
            'edit' => EditProject::route('/{record}/edit'),
        ];
    }
}
