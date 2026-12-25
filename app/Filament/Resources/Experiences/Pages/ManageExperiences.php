<?php

namespace App\Filament\Resources\Experiences\Pages;

use App\Filament\Resources\Concerns\ManagesContent;
use App\Filament\Resources\Experiences\ExperienceResource;
use Filament\Resources\Pages\ManageRecords;

/**
 * The page of this section. Adding and editing open in a window above the list.
 * صفحة قسم الخبرات، والإضافة والتعديل في نافذة فوق القائمة
 */
class ManageExperiences extends ManageRecords
{
    use ManagesContent;

    protected static string $resource = ExperienceResource::class;
}
