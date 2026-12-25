<?php

// The panel: who may enter, every page in every language, the limit on failed logins, and the first account.
// لوحة التحكم: من يدخلها، وكل صفحة بكل لغة، وحد محاولات الدخول، وأول حساب

use App\Http\Middleware\SetAdminLocale;
use App\Models\Message;
use App\Models\User;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Livewire\Livewire;

$pages = [
    '/admin', '/admin/messages', '/admin/projects', '/admin/projects/create', '/admin/experiences', '/admin/education',
    '/admin/certificates', '/admin/technologies', '/admin/skills', '/admin/spoken-languages', '/admin/site-settings', '/admin/backup',
];

beforeEach(function () {
    $this->withoutVite();
    createSite();
    Filament::setCurrentPanel('admin');
});

it('sends guests to the login page', function (string $path) {
    $this->get($path)->assertRedirect('/admin/login');
})->with($pages);

it('keeps out users who are not admins', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
});

it('opens every page in every language without a missing text', function (string $path) {
    $this->actingAs(createAdmin());
    Message::factory()->create();

    foreach (['ar' => 'rtl', 'en' => 'ltr', 'tr' => 'ltr'] as $locale => $dir) {
        $page = $this->withCookie(SetAdminLocale::COOKIE, $locale)->get($path)->assertOk()
            ->assertSee("lang=\"{$locale}\"", false)
            ->assertSee("dir=\"{$dir}\"", false);

        expect(strip_tags($page->getContent()))->not->toMatch('/\badmin\.[a-z_]+\.[a-z_.]+/');
    }
})->with($pages);

it('remembers the chosen language on the login page', function () {
    $this->get('/admin/login?locale=tr')->assertRedirect('/admin/login')->assertCookie(SetAdminLocale::COOKIE, 'tr');

    $this->withCookie(SetAdminLocale::COOKIE, 'tr')->get('/admin/login')
        ->assertSee('lang="tr"', false)
        ->assertSee('href="'.url('/admin/login?locale=ar').'"', false);

    $this->withCookie(SetAdminLocale::COOKIE, 'fr')->get('/admin/login')->assertSee('lang="ar"', false);
});

it('locks the login form after 5 failed attempts', function () {
    $admin = createAdmin();
    $signIn = fn (string $password) => Livewire::test(Login::class)
        ->fillForm(['email' => $admin->email, 'password' => $password])
        ->call('authenticate');

    foreach (range(1, 5) as $attempt) {
        $signIn('wrong-password');
    }

    $signIn('password');

    $this->assertGuest();
});

it('explains how to create the first account, on the developer machine only', function () {
    $this->get('/admin/login')->assertDontSee('app:create-admin');

    $this->app->detectEnvironment(fn () => 'local');
    $this->get('/admin/login')->assertSee('php artisan app:create-admin');

    createAdmin();
    $this->get('/admin/login')->assertDontSee('app:create-admin');
});

it('creates an admin from the command line', function () {
    $this->artisan('app:create-admin')
        ->expectsQuestion('Name', 'Main')
        ->expectsQuestion('Email', 'admin@example.com')
        ->expectsQuestion('Password', 'Str0ng-pass!')
        ->assertSuccessful();

    expect(User::where('email', 'admin@example.com')->sole())
        ->is_admin->toBeTrue()
        ->password->not->toBe('Str0ng-pass!');
});
