<?php

namespace App\Filament\Widgets;

use App\Enums\MessageStatus;
use App\Filament\Pages\SiteSettings;
use App\Filament\Resources\Certificates\CertificateResource;
use App\Filament\Resources\Messages\MessageResource;
use App\Filament\Resources\Projects\ProjectResource;
use App\Models\Certificate;
use App\Models\Message;
use App\Models\Project;
use App\Services\CvPdf;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * The four boxes at the top of the panel's first page: new messages, projects, certificates and CV files.
 * المربعات الأربعة في أعلى الصفحة الأولى: الرسائل الجديدة والمشاريع والشهادات وملفات السيرة
 */
class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    // The numbers refresh by themselves every minute.
    // الأرقام تتحدث وحدها كل دقيقة
    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        return [
            Stat::make(__('admin.dashboard.new_messages'), Message::query()->where('status', MessageStatus::New)->count())->url(MessageResource::getUrl()),
            Stat::make(__('admin.dashboard.projects'), Project::query()->where('is_visible', true)->count())->url(ProjectResource::getUrl()),
            Stat::make(__('admin.dashboard.certificates'), Certificate::query()->where('is_visible', true)->count())->url(CertificateResource::getUrl()),
            Stat::make(__('admin.dashboard.cv'), __('admin.dashboard.cv_'.$this->cvStatus()))->url(SiteSettings::getUrl(['tab' => 'cv'])),
        ];
    }

    /**
     * Tells the owner when the content changed after the PDF files were created.
     * ينبّه صاحب الموقع إذا تغيّر المحتوى بعد إنشاء ملفات السيرة
     */
    private function cvStatus(): string
    {
        return match (true) {
            blank(setting('cv_files')) => 'missing',
            app(CvPdf::class)->isOutdated() => 'outdated',
            default => 'ready',
        };
    }
}
