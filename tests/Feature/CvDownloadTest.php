<?php

// The CV file: downloading it, creating it in every language, and the note when it is outdated.
// ملف السيرة: تحميله وإنشاؤه بكل لغة، والتنبيه عندما يصبح قديمًا

use App\Filament\Pages\SiteSettings;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Services\CvPdf;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

$needsBuild = fn () => ! file_exists(public_path('build/manifest.json'));

beforeEach(function () {
    Storage::fake('public');
    createSite();
});

it('downloads the PDF of the current language under the name of its owner', function () {
    Storage::disk('public')->put('cv/en.pdf', '%PDF-1.7 english');
    SiteSetting::first()->update(['cv_files' => ['en' => 'cv/en.pdf']]);

    $response = $this->get('/en/cv')->assertOk()->assertDownload('Main-Alashram-CV-EN.pdf');

    expect($response->streamedContent())->toBe('%PDF-1.7 english');
});

it('opens a page ready to print when a language has no file', function () {
    Project::create(['title' => ['en' => 'Store', 'ar' => 'متجر'], 'tags' => ['ar' => ['Laravel', 'MySQL']], 'live_url' => 'https://www.example.com/']);
    Storage::disk('public')->put('cv/en.pdf', '%PDF-1.7 english');
    SiteSetting::first()->update(['cv_files' => ['en' => 'cv/en.pdf']]);

    $this->get('/ar/cv')->assertOk()
        ->assertSee('<html lang="ar" dir="rtl">', false)
        ->assertSee('معن الأشرم')
        ->assertSee('متجر')
        ->assertSee('Laravel · MySQL')
        ->assertSee('<bdi dir="ltr">example.com</bdi>', false)
        // Fonts are part of the page, so it looks the same wherever it is opened.
        // الخطوط جزء من الصفحة، فيبقى شكلها نفسه أينما فُتحت
        ->assertSee('data:font/woff2;base64,', false)
        ->assertDontSee('.woff2)', false);
})->skip($needsBuild, 'Needs npm run build');

it('creates a PDF in every language and replaces the old files', function () {
    $pdf = app(CvPdf::class);
    $first = $pdf->generate();

    expect(array_keys($first))->toBe(['ar', 'en', 'tr'])
        ->and($first['en'])->toMatch('#^cv/Main-Alashram-CV-EN-[0-9a-f]{12}\.pdf$#')
        ->and(Storage::disk('public')->get($first['ar']))->toStartWith('%PDF')
        ->and($pdf->isOutdated())->toBeFalse();

    SiteSetting::first()->update(['headline' => ['en' => 'Software Engineer']]);
    expect($pdf->isOutdated())->toBeTrue();

    $second = $pdf->generate();
    expect($pdf->isOutdated())->toBeFalse()
        ->and(Storage::disk('public')->allFiles('cv'))->toEqualCanonicalizing(array_values($second))
        ->and(glob(storage_path('framework/cv-*')))->toBe([]);
})->skip(fn () => $needsBuild() || ! app(CvPdf::class)->isAvailable(), 'Needs npm run build and Chrome or Edge');

it('tells the owner in the panel when the files fell behind the content', function () {
    Filament::setCurrentPanel('admin');
    $this->actingAs(createAdmin());

    $pdf = app(CvPdf::class);
    $files = [];
    foreach (['ar', 'en', 'tr'] as $locale) {
        $files[$locale] = "cv/CV-{$locale}-".substr(hash('sha256', $pdf->html($locale)), 0, 12).'.pdf';
        Storage::disk('public')->put($files[$locale], '%PDF');
    }
    SiteSetting::first()->update(['cv_files' => $files]);

    Livewire::test(SiteSettings::class)->assertDontSee(__('admin.settings.help.cv_files_outdated'));

    Project::create(['title' => 'New project']);

    Livewire::test(SiteSettings::class)->assertSee(__('admin.settings.help.cv_files_outdated'));
})->skip(fn () => $needsBuild() || ! app(CvPdf::class)->isAvailable(), 'Needs npm run build and Chrome or Edge');

it('never calls a file uploaded by hand outdated', function () {
    Storage::disk('public')->put('cv/my-own.pdf', '%PDF');
    SiteSetting::first()->update(['cv_files' => ['ar' => 'cv/my-own.pdf']]);

    expect(app(CvPdf::class)->isOutdated())->toBeFalse();
});

it('explains what is missing when there is no browser', function () {
    config(['services.cv.browser' => 'C:/nowhere/chrome.exe']);

    expect(app(CvPdf::class)->isAvailable())->toBeFalse();
    $this->artisan('cv:pdf')->expectsOutputToContain('CV_BROWSER')->assertFailed();
})->skip($needsBuild, 'Needs npm run build');
