<?php

namespace App\Filament\Resources\SpokenLanguages\Pages;

use App\Filament\Resources\Concerns\ManagesContent;
use App\Filament\Resources\SpokenLanguages\SpokenLanguageResource;
use Filament\Resources\Pages\ManageRecords;

/**
 * The page of this section. Adding and editing open in a window above the list.
 * صفحة قسم اللغات، والإضافة والتعديل في نافذة فوق القائمة
 */
class ManageSpokenLanguages extends ManageRecords
{
    use ManagesContent;

    protected static string $resource = SpokenLanguageResource::class;
}
