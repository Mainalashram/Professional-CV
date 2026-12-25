<?php

namespace App\Console\Commands;

use App\Models\SiteSetting;
use App\Services\CvPdf;
use Illuminate\Console\Command;
use RuntimeException;

/**
 * php artisan cv:pdf: creates the CV files again in every language, like the button in the site settings.
 * أمر ينشئ ملفات السيرة من جديد بكل لغة، مثل الزر الموجود في إعدادات الموقع
 */
class GenerateCvPdf extends Command
{
    protected $signature = 'cv:pdf';

    protected $description = 'Create the CV as a PDF in every language from the current content';

    public function handle(CvPdf $pdf): int
    {
        if (SiteSetting::current() === null) {
            $this->components->error('The site has no content yet. Run: php artisan migrate --seed');

            return self::FAILURE;
        }

        try {
            $files = $pdf->generate();
        } catch (RuntimeException $e) {
            $this->components->error($e->getMessage());

            return self::FAILURE;
        }

        foreach ($files as $path) {
            $this->components->twoColumnDetail(SiteSetting::disk()->path($path), round(SiteSetting::disk()->size($path) / 1024).' KB');
        }

        return self::SUCCESS;
    }
}
