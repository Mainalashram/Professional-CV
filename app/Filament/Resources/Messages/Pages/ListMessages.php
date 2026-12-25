<?php

namespace App\Filament\Resources\Messages\Pages;

use App\Filament\Resources\Concerns\HasResourceDescription;
use App\Filament\Resources\Messages\MessageResource;
use Filament\Resources\Pages\ListRecords;

/**
 * The inbox, with the newest message first.
 * صندوق الرسائل، والأحدث أولًا
 */
class ListMessages extends ListRecords
{
    use HasResourceDescription;

    protected static string $resource = MessageResource::class;
}
