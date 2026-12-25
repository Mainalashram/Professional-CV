<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Filament\Resources\Concerns\ManagesContent;
use App\Filament\Resources\Projects\ProjectResource;
use Filament\Resources\Pages\ListRecords;

/**
 * The list of projects, ordered by dragging.
 * قائمة المشاريع، وتُرتب بالسحب
 */
class ListProjects extends ListRecords
{
    use ManagesContent;

    protected static string $resource = ProjectResource::class;
}
