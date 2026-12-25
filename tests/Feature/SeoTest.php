<?php

// What search engines read: titles, descriptions, links between the languages and the sitemap.
// ما تقرؤه محركات البحث: العناوين والأوصاف وروابط اللغات وخريطة الموقع

use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Technology;

beforeEach(function () {
    $this->withoutVite();
    createSite(['github_username' => null, 'seo_title' => ['ar' => 'عنوان', 'en' => 'Title', 'tr' => 'Başlık']]);
});

function attributesOf(string $html, string $pattern): array
{
    preg_match_all($pattern, $html, $matches);

    return $matches[1];
}

it('gives each language its own title, description and address', function () {
    foreach (['ar' => 'عنوان', 'en' => 'Title', 'tr' => 'Başlık'] as $locale => $title) {
        $html = $this->get("/{$locale}")->getContent();

        expect(attributesOf($html, '/<title>(.*?)<\/title>/'))->toBe([$title])
            ->and(attributesOf($html, '/<meta name="description" content="(.*?)">/')[0])->toBe(SiteSetting::first()->getTranslation('intro', $locale))
            ->and(attributesOf($html, '/<link rel="canonical" href="([^"]+)"/')[0])->toEndWith("/{$locale}")
            ->and(attributesOf($html, '/<link rel="alternate" hreflang="([^"]+)"/'))->toBe(['ar', 'en', 'tr', 'x-default'])
            ->and(substr_count($html, '<h1'))->toBe(1);
    }
});

it('describes the person to search engines', function () {
    Technology::create(['name' => 'Laravel']);

    $json = attributesOf($this->get('/en')->getContent(), '/<script type="application\/ld\+json">(.*?)<\/script>/s')[0];
    $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);

    expect($data['@type'])->toBe('ProfilePage')
        ->and($data['mainEntity'])->toMatchArray([
            '@type' => 'Person', 'name' => 'Main Alashram', 'alternateName' => ['معن الأشرم'], 'jobTitle' => 'Computer Engineer', 'knowsAbout' => ['Laravel'],
        ]);
});

it('cannot be broken out of through structured data', function () {
    SiteSetting::first()->update(['headline' => ['en' => '</script><script>alert(1)</script>']]);

    $this->get('/en')->assertDontSee('<script>alert(1)', false);
});

it('lists every language in the sitemap', function () {
    Project::create(['title' => 'Store']);

    $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    $xml = simplexml_load_string($response->getContent());

    expect(array_map(fn ($url) => (string) $url->loc, iterator_to_array($xml->url, false)))->toBe([url('/ar'), url('/en'), url('/tr')])
        ->and((string) $xml->url[0]->lastmod)->not->toBeEmpty();
});

it('keeps search engines out of the panel', function () {
    $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('Sitemap: '.url('/sitemap.xml'));
    $this->get('/en/missing')->assertSee('<meta name="robots" content="noindex">', false);
});
