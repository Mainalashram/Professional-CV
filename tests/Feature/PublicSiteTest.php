<?php

// The public page: languages, sections, pictures, hidden items and unknown addresses.
// الموقع العام: اللغات والأقسام والصور والعناصر المخفية والروابط غير الموجودة

use App\Enums\Device;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SpokenLanguage;
use App\Models\Technology;
use App\Support\BrandIcon;

beforeEach(function () {
    $this->withoutVite();
});

it('opens in the language the browser asks for', function (string $header, string $locale) {
    $this->get('/', ['Accept-Language' => $header])->assertRedirect("/{$locale}");
})->with([
    'Arabic' => ['ar-SY,ar;q=0.9,en;q=0.8', 'ar'],
    'English' => ['en-US,en;q=0.9', 'en'],
    'Turkish' => ['tr-TR,tr;q=0.9,en;q=0.8', 'tr'],
    'second choice' => ['de-DE,de;q=0.9,en;q=0.8', 'en'],
    'none it knows' => ['ja', 'ar'],
]);

it('keeps the addresses of the first version working', function () {
    $this->get('/cv/en')->assertStatus(301)->assertRedirect('/en');
    $this->get('/cv/tr')->assertStatus(301)->assertRedirect('/tr');
});

it('shows the CV in each language and direction', function (string $locale, string $dir, string $name, string $heading) {
    createSite();
    Project::create(['title' => ['ar' => 'متجر', 'en' => 'Store', 'tr' => 'Mağaza']]);

    $this->get("/{$locale}")
        ->assertOk()
        ->assertSee("<html lang=\"{$locale}\" dir=\"{$dir}\">", false)
        ->assertSee($name)
        ->assertSee($heading)
        ->assertSee(route('cv', ['locale' => $locale]));
})->with([
    ['ar', 'rtl', 'معن الأشرم', 'المشاريع المميزة'],
    ['en', 'ltr', 'Main Alashram', 'Featured Projects'],
    ['tr', 'ltr', 'Main Alashram', 'Öne Çıkan Projeler'],
]);

it('shows every section of the content', function () {
    createSite();
    Project::create(['title' => 'Flagship', 'live_url' => 'https://example.com', 'note' => 'Private code', 'tags' => ['ar' => ['Laravel', 'MySQL']]]);
    Project::create(['title' => 'Side project', 'is_featured' => false, 'source_url' => 'https://github.com/example/side']);
    Experience::create(['role' => 'Founder', 'company' => 'Company', 'start_year' => 2017]);
    Education::create(['degree' => 'Engineering', 'institution' => 'University', 'start_year' => 2018, 'end_year' => 2022]);
    Certificate::create(['title' => 'Excel', 'issuer' => 'Udemy', 'year' => 2021]);
    Technology::create(['name' => 'C++', 'icon' => 'cplusplus']);
    Skill::create(['name' => 'Backend', 'level' => 95]);
    SpokenLanguage::create(['name' => 'Turkish', 'level' => 'B2']);

    $this->get('/ar')->assertOk()
        ->assertSeeInOrder(['Backend', '95%', 'Flagship', 'Side project', 'Founder', 'Company', 'Engineering', 'Excel', 'Turkish', 'B2'])
        ->assertSee('2017 – الآن')
        ->assertSee('2018 – 2022')
        ->assertSee('href="https://example.com"', false)
        ->assertSee('Private code')
        ->assertSee('href="https://github.com/example/side"', false)
        ->assertSee('<bdi dir="ltr">C++</bdi>', false);
});

it('shows only the year of graduation when a degree has no start', function (string $locale, string $text) {
    createSite();
    Education::create(['degree' => 'Engineering', 'end_year' => 2026]);

    $this->get("/{$locale}")->assertOk()->assertSee($text);
})->with([['ar', 'تخرّج 2026'], ['en', 'Graduated 2026'], ['tr', '2026 mezunu']]);

it('shows the pictures of a project by device, with a button for each', function () {
    createSite();
    $project = Project::create(['title' => 'Store', 'cover_image' => 'projects/cover']);
    $project->syncScreens(Device::Mobile, ['projects/phone-1', 'projects/phone-2']);
    $project->syncScreens(Device::Desktop, ['projects/desktop']);

    $this->get('/en')->assertOk()
        ->assertSeeInOrder(['data-gallery-group="overview"', 'data-gallery-group="desktop"', 'data-gallery-group="mobile"', '1/4'], false)
        ->assertSeeInOrder(['projects/cover/large.webp', 'projects/desktop/large.webp', 'projects/phone-1/large.webp', 'projects/phone-2/large.webp'], false)
        ->assertDontSee('data-gallery-group="tablet"', false);
});

it('needs no buttons for a project with one picture', function () {
    createSite();
    Project::create(['title' => 'Store', 'cover_image' => 'projects/cover']);

    $this->get('/en')->assertSee('projects/cover/large.webp', false)->assertDontSee('data-gallery-group', false);
});

it('finds the logo that belongs to a tag', function (string $tag, ?string $logo) {
    expect(BrandIcon::matching($tag))->toBe($logo);
})->with([
    ['Laravel', 'laravel'],
    ['laravel 12', 'laravel'],
    ['.NET Framework', 'dotnet'],
    ['UI/UX Design', 'ui-design'],
    ['MERN Stack', null],
    ['', null],
]);

it('leaves out hidden items and empty sections', function () {
    createSite();
    Project::create(['title' => 'Hidden project', 'is_visible' => false]);

    $this->get('/en')->assertOk()
        ->assertDontSee('Hidden project')
        ->assertDontSee('id="projects"', false)
        ->assertDontSee('id="certificates"', false);
});

it('orders items as the panel does', function () {
    createSite();
    [$first, $second] = [Project::create(['title' => 'Alpha']), Project::create(['title' => 'Beta'])];
    $second->update(['sort_order' => 0]);

    $this->get('/en')->assertSeeInOrder(['Beta', 'Alpha']);
});

it('falls back to a language that has the text', function () {
    createSite();
    Project::create(['title' => ['tr' => 'Yalnızca Türkçe']]);

    $this->get('/en')->assertSee('Yalnızca Türkçe');
});

it('removes scripts from rich text', function () {
    createSite(['about' => ['en' => '<p>Hello <strong>there</strong></p><script>alert(1)</script><img src="x" onerror="alert(1)">']]);

    $this->get('/en')->assertSee('<strong>there</strong>', false)->assertDontSee('alert(1)', false);
});

it('works before any content is added', function () {
    $this->get('/ar')->assertOk();
    $this->get('/en/cv')->assertOk();
})->skip(fn () => ! file_exists(public_path('build/manifest.json')), 'Needs npm run build');

it('answers unknown addresses with a page in the right language', function () {
    createSite();

    $this->get('/en/nothing-here')->assertNotFound()->assertSee('Page not found')->assertSee('lang="en"', false);
    $this->get('/nothing-here')->assertNotFound()->assertSee('الصفحة غير موجودة')->assertSee('dir="rtl"', false);
});
