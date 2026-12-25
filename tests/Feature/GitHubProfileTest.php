<?php

// The GitHub section. The answers are made up, so no test connects to GitHub.
// قسم جيت هاب، والردود هنا وهمية، فلا يتصل أي اختبار بالموقع الحقيقي

use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->withoutVite();
    createSite(['github_username' => 'octocat']);
});

function repository(string $name, array $attributes = []): array
{
    return [
        'name' => $name, 'html_url' => "https://github.com/octocat/{$name}", 'description' => null,
        'language' => 'PHP', 'pushed_at' => '2026-03-15T10:00:00Z', 'fork' => false, 'archived' => false, ...$attributes,
    ];
}

it('shows the latest public repositories', function () {
    Http::fake(['api.github.com/*' => Http::response([
        repository('newest', ['pushed_at' => '2026-04-03T10:00:00Z']),
        repository('copied', ['fork' => true]),
        repository('older', ['pushed_at' => '2026-01-02T10:00:00Z', 'language' => 'Python']),
    ])]);

    // The first visit does not wait for GitHub: the answer is kept for the next one.
    // الزيارة الأولى لا تنتظر جيت هاب، ويُحفظ الرد للزيارة التالية
    $this->get('/en')->assertOk()->assertDontSee('id="github"', false);

    $this->get('/en')->assertOk()
        ->assertSee('id="github"', false)
        ->assertSeeInOrder(['newest', '3 April 2026', 'older', '2 January 2026'])
        ->assertDontSee('copied');

    Http::assertSentCount(1);
});

it('leaves the section out when GitHub does not answer', function () {
    Http::fake(['api.github.com/*' => Http::response(status: 503)]);

    $this->get('/en')->assertOk();

    $this->get('/en')->assertOk()->assertDontSee('id="github"', false);
});

it('sends nothing about the visitor or the owner', function () {
    Http::fake(['api.github.com/*' => Http::response([])]);

    $this->get('/en')->assertOk();

    Http::assertSent(fn ($request) => str_contains($request->url(), '/users/octocat/repos')
        && ! str_contains(json_encode($request->headers()), 'owner@example.com')
        && ! $request->hasHeader('Authorization'));
});
