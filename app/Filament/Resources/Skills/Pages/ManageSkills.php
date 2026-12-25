<?php

namespace App\Filament\Resources\Skills\Pages;

use App\Filament\Resources\Concerns\ManagesContent;
use App\Filament\Resources\Skills\SkillResource;
use Filament\Resources\Pages\ManageRecords;

/**
 * The page of this section. Adding and editing open in a window above the list.
 * صفحة قسم المهارات، والإضافة والتعديل في نافذة فوق القائمة
 */
class ManageSkills extends ManageRecords
{
    use ManagesContent;

    protected static string $resource = SkillResource::class;
}
