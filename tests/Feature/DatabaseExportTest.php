<?php

// The copy of the database: it restores to the same data, and only the owner can download it.
// نسخة قاعدة البيانات: تُسترجع بالبيانات نفسها، ولا ينزّلها إلا صاحب الموقع

use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->withoutVite();
    createSite();
});

it('gives the admin a copy that restores to the same data', function () {
    $body = "O'Reilly; \"نص\" \\ سطر\nثانٍ";
    Message::factory()->create(['body' => $body]);
    DB::table('cache')->insert(['key' => 'private-cache-entry', 'value' => 'x', 'expiration' => 1]);

    $this->actingAs(createAdmin());
    $this->get('/admin/backup')->assertOk()->assertSee(route('admin.database-export'), false);

    $response = $this->get(route('admin.database-export'))->assertOk();
    $sql = $response->streamedContent();

    expect($response->headers->get('content-disposition'))->toContain('.sql')
        ->and($sql)->not->toContain('private-cache-entry');

    $copy = new PDO('sqlite::memory:');
    $copy->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $copy->exec($sql);

    expect($copy->query('select body from messages')->fetchColumn())->toBe($body)
        ->and((int) $copy->query('select count(*) from users')->fetchColumn())->toBe(User::count())
        ->and((int) $copy->query('select count(*) from cache')->fetchColumn())->toBe(0);
});

it('keeps the copy away from everyone else', function () {
    $this->get(route('admin.database-export'))->assertRedirect('/admin/login');

    $this->actingAs(User::factory()->create())->get(route('admin.database-export'))->assertForbidden();
});
