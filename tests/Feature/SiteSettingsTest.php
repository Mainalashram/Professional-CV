<?php

// The site settings: saving, colours that stay readable, and deleting replaced files.
// إعدادات الموقع: الحفظ وألوان تبقى مقروءة وحذف الملفات المستبدلة

use App\Filament\Pages\SiteSettings;
use App\Models\SiteSetting;
use App\Support\Theme;
use Filament\Facades\Filament;
use Filament\Support\Colors\Color;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('public');
    createSite();
    Filament::setCurrentPanel('admin');
    $this->actingAs(createAdmin());
});

it('reads settings through the setting() helper', function () {
    expect(setting('email'))->toBe('owner@example.com')
        ->and(setting('missing_key', 'fallback'))->toBe('fallback');
});

it('shows a saved change on the site at once', function () {
    $this->get('/en')->assertSee('Main Alashram');

    Livewire::test(SiteSettings::class)
        ->assertSchemaStateSet(['name.en' => 'Main Alashram'])
        ->fillForm([
            'name' => ['ar' => 'معن', 'en' => 'New Name', 'tr' => ''],
            'primary_color' => '#0f766e',
            'phone' => '+90 111 222 33 44',
            'photo' => UploadedFile::fake()->image('me.jpg', 1200, 1500),
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $photo = SiteSetting::first()->photo;
    Storage::disk('public')->assertExists("{$photo}/medium.webp");

    $this->get('/en')->assertSee('New Name')->assertSee('--accent:#0f766e;', false)
        ->assertSee('href="tel:+901112223344"', false)
        ->assertSee("{$photo}/medium.webp", false);
    $this->get('/tr')->assertSee('معن');
});

it('refuses colours that make text hard to read, and a GitHub address in place of the name', function () {
    Livewire::test(SiteSettings::class)
        ->fillForm(['ink_color' => '#999999', 'paper_color' => '#ffffff', 'github_username' => 'https://github.com/someone'])
        ->call('save')
        ->assertHasFormErrors(['paper_color', 'github_username']);
});

it('keeps links readable on both backgrounds whatever the main colour is', function (string $color) {
    SiteSetting::first()->update(['primary_color' => $color]);
    $theme = Theme::variables();

    expect(Color::calculateContrastRatio($theme['--accent-on-paper'], $theme['--paper']))->toBeGreaterThanOrEqual(4.5)
        ->and(Color::calculateContrastRatio($theme['--accent-on-ink'], $theme['--ink']))->toBeGreaterThanOrEqual(4.5)
        ->and(Color::calculateContrastRatio($theme['--on-accent'], $theme['--accent']))->toBeGreaterThanOrEqual(4.5);
})->with(['emerald' => '#10b981', 'blue' => '#2563eb', 'yellow' => '#facc15', 'navy' => '#0b1f4b', 'red' => '#dc2626', 'grey' => '#94a3b8']);

it('deletes a file from the disk when another one replaces it', function () {
    Storage::disk('public')->put('settings/old.jpg', 'x');
    Storage::disk('public')->put('cv/old.pdf', 'x');
    Storage::disk('public')->put('cv/kept.pdf', 'x');
    SiteSetting::first()->update(['og_image' => 'settings/old.jpg', 'cv_files' => ['ar' => 'cv/old.pdf', 'en' => 'cv/kept.pdf']]);

    SiteSetting::first()->update(['og_image' => null, 'cv_files' => ['en' => 'cv/kept.pdf']]);

    Storage::disk('public')->assertMissing(['settings/old.jpg', 'cv/old.pdf']);
    Storage::disk('public')->assertExists('cv/kept.pdf');
});
