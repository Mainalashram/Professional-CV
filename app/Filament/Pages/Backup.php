<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Gate;

/**
 * The page that downloads a copy of the database.
 * صفحة تنزيل نسخة من قاعدة البيانات
 */
class Backup extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCircleStack;

    protected static ?int $navigationSort = 95;

    public static function canAccess(): bool
    {
        return Gate::allows('export-database');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('admin.nav.administration');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.backup.title');
    }

    public function getTitle(): string
    {
        return __('admin.backup.title');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('admin.backup.heading'))
                ->description(__('admin.backup.description'))
                ->schema([
                    ...array_map(fn (string $note) => Text::make($note), __('admin.backup.notes')),
                    Actions::make([
                        Action::make('export')
                            ->label(__('admin.backup.download'))
                            ->icon(Heroicon::OutlinedArrowDownTray)
                            ->url(route('admin.database-export')),
                    ]),
                ]),
        ]);
    }
}
