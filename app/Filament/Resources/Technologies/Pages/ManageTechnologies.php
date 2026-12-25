<?php

namespace App\Filament\Resources\Technologies\Pages;

use App\Filament\Resources\Concerns\ManagesContent;
use App\Filament\Resources\Technologies\TechnologyResource;
use Filament\Resources\Pages\ManageRecords;

/**
 * The page of this section. Adding and editing open in a window above the list.
 * صفحة قسم التقنيات، والإضافة والتعديل في نافذة فوق القائمة
 */
class ManageTechnologies extends ManageRecords
{
    use ManagesContent;

    protected static string $resource = TechnologyResource::class;
}
