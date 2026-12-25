<?php

// The contact form: saving, the email to the owner, wrong input, bots and too many messages.
// نموذج التواصل: الحفظ والبريد والأخطاء والبرامج الآلية وكثرة الرسائل

use App\Enums\MessageStatus;
use App\Models\Message;
use App\Notifications\MessageReceived;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    $this->withoutVite();
    createSite();
});

function writeMessage(array $data = [], string $locale = 'en')
{
    return test()->post("/{$locale}/messages", [
        'name' => 'Ayşe Yılmaz',
        'email' => 'ayse@example.com',
        'phone' => '+90 532 123 45 67',
        'body' => 'We are looking for a Laravel developer.',
        ...$data,
    ]);
}

it('saves the message and tells the owner by email', function () {
    Notification::fake();

    writeMessage(locale: 'tr')->assertRedirect('/tr#message');

    expect(Message::sole())
        ->name->toBe('Ayşe Yılmaz')
        ->locale->toBe('tr')
        ->status->toBe(MessageStatus::New);

    Notification::assertSentOnDemand(MessageReceived::class, fn ($notification, $channels, AnonymousNotifiable $to) => $to->routes['mail'] === 'owner@example.com');
});

it('thanks the visitor on the page', function () {
    $this->followingRedirects();

    writeMessage()->assertOk()->assertSee('Your message has arrived')->assertDontSee('data-contact-form', false);
});

it('writes an email the owner can answer directly', function () {
    writeMessage();
    app()->setLocale('ar');

    $mail = (new MessageReceived(Message::sole()))->toMail(new AnonymousNotifiable);

    expect($mail->replyTo)->toBe([['ayse@example.com', 'Ayşe Yılmaz']])
        ->and((string) $mail->render())->toContain('dir="rtl"', 'Ayşe Yılmaz', 'We are looking for a Laravel developer.', '/admin/messages/');
});

it('returns to the form with what was written when something is missing', function () {
    $this->from('/ar')->followingRedirects();

    writeMessage(['email' => 'not-an-email', 'body' => ''], 'ar')
        ->assertSee('اكتب بريدًا إلكترونيًا صحيحًا')
        ->assertSee('حقل الرسالة مطلوب.')
        ->assertSee('value="Ayşe Yılmaz"', false)
        ->assertSee('aria-invalid="true"', false);

    expect(Message::count())->toBe(0);
});

it('stores plain text only', function () {
    writeMessage(['name' => '<b>Ali</b>', 'body' => 'Hello <script>alert(1)</script> there, friend']);

    expect(Message::sole())->name->toBe('Ali')->body->not->toContain('<script>');
});

it('ignores bots without telling them', function () {
    Notification::fake();

    writeMessage(['website' => 'https://spam.example'])->assertRedirect('/en#message')->assertSessionHas('message_sent');

    expect(Message::count())->toBe(0);
    Notification::assertNothingSent();
});

it('asks for patience after many messages', function () {
    foreach (range(1, 5) as $ignored) {
        writeMessage();
    }

    $this->from('/en')->followingRedirects();
    writeMessage()->assertSee('Several messages arrived from you');

    expect(Message::count())->toBe(5);
});

it('keeps the message when the mail server fails', function () {
    config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 1]);
    Log::shouldReceive('error')->atLeast()->once();

    writeMessage()->assertRedirect('/en#message');

    expect(Message::count())->toBe(1);
});
