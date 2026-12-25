<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Filament\Resources\Projects\ProjectResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

/**
 * The page that edits a project, with a button that shows it on the site.
 * صفحة تعديل المشروع، مع زر يعرضه في الموقع
 */
class EditProject extends EditRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')
                ->label(__('admin.actions.preview'))
                ->icon(Heroicon::OutlinedEye)
                ->color('gray')
                ->url(fn (): string => route('home', ['locale' => app()->getLocale()]).'#project-'.$this->getRecord()->getKey())
                ->openUrlInNewTab()
                ->visible(fn (): bool => $this->getRecord()->is_visible),
            DeleteAction::make(),
        ];
    }
}
