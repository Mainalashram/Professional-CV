<?php

// Protection: security headers, nothing loaded from other sites, and no error details for visitors.
// الحماية: ترويسات الأمان، وعدم التحميل من مواقع أخرى، وإخفاء تفاصيل الأخطاء عن الزوار

use App\Models\Project;
use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;

beforeEach(function () {
    createSite();
    // The content policy is left off while a local Vite dev server runs.
    // سياسة المحتوى تتوقف أثناء عمل خادم التطوير
    Vite::useHotFile(storage_path('framework/testing/no-hot-file'));
});

$needsBuild = fn () => ! file_exists(public_path('build/manifest.json'));

it('sends security headers, with a content policy on the public site', function () {
    $page = $this->get('/en')->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

    $policy = $page->headers->get('Content-Security-Policy');
    preg_match("/'nonce-([^']+)'/", $policy, $nonce);
    preg_match_all('/<(?:script|style)(?![^>]*type="application\/ld\+json")([^>]*)>/', $page->getContent(), $tags);

    expect($policy)->toContain("default-src 'self'", "object-src 'none'")->not->toContain('unsafe-inline')
        ->and($tags[1])->not->toBeEmpty()->each->toContain("nonce=\"{$nonce[1]}\"")
        ->and($page->getContent())->not->toMatch('/<[^>]+\sstyle="/');

    expect($this->get('/admin/login')->headers->has('Content-Security-Policy'))->toBeFalse();
})->skip($needsBuild, 'Needs npm run build');

it('loads nothing from other sites', function () {
    Project::create(['title' => 'Store', 'live_url' => 'https://example.com']);

    preg_match_all('/<(?:img|script|link|iframe)[^>]*\s(?:src|href)="(https?:\/\/[^"]+)"/', $this->get('/en')->getContent(), $urls);

    expect($urls[1])->not->toBeEmpty()->each->toStartWith('http://localhost');
})->skip($needsBuild, 'Needs npm run build');

it('never shows error details on the live site', function () {
    Route::middleware('web')->get('/en/broken', fn () => throw new RuntimeException('Secret detail'));
    config(['app.debug' => false]);

    $this->get('/en/broken')->assertServerError()->assertSee('An unexpected error occurred')->assertDontSee('Secret detail');
})->skip($needsBuild, 'Needs npm run build');

it('turns debugging off in production whatever the .env says', function () {
    config(['app.debug' => true]);
    $this->app->detectEnvironment(fn () => 'production');

    (new AppServiceProvider($this->app))->boot();

    expect(config('app.debug'))->toBeFalse();
});
