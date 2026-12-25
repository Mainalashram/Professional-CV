<?php

namespace App\Filament\Resources\Education\Pages;

use App\Filament\Resources\Concerns\ManagesContent;
use App\Filament\Resources\Education\EducationResource;
use Filament\Resources\Pages\ManageRecords;

/**
 * The page of this section. Adding and editing open in a window above the list.
 * صفحة قسم التعليم، والإضافة والتعديل في نافذة فوق القائمة
 */
class ManageEducation extends ManageRecords
{
    use ManagesContent;

    protected static string $resource = EducationResource::class;
}
