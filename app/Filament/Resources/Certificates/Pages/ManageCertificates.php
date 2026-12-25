<?php

namespace App\Filament\Resources\Certificates\Pages;

use App\Filament\Resources\Certificates\CertificateResource;
use App\Filament\Resources\Concerns\ManagesContent;
use Filament\Resources\Pages\ManageRecords;

/**
 * The page of this section. Adding and editing open in a window above the list.
 * صفحة قسم الشهادات، والإضافة والتعديل في نافذة فوق القائمة
 */
class ManageCertificates extends ManageRecords
{
    use ManagesContent;

    protected static string $resource = CertificateResource::class;
}
