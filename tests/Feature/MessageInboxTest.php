<?php

// Messages in the panel: the counter, reading, replying, the status and the search.
// الرسائل في اللوحة: العدّاد والقراءة والرد والحالة والبحث

use App\Enums\MessageStatus;
use App\Filament\Resources\Messages\MessageResource;
use App\Filament\Resources\Messages\Pages\ListMessages;
use App\Filament\Resources\Messages\Pages\ViewMessage;
use App\Models\Message;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    $this->withoutVite();
    createSite();
    Filament::setCurrentPanel('admin');
    $this->actingAs(createAdmin());
});

it('counts new messages and marks them read when they are opened', function () {
    [$message] = Message::factory()->count(2)->create(['status' => MessageStatus::New]);
    expect(MessageResource::getNavigationBadge())->toBe('2');

    Livewire::test(ViewMessage::class, ['record' => $message->getRouteKey()])->assertOk()->assertSee($message->body);

    expect($message->refresh()->status)->toBe(MessageStatus::Read)
        ->and(MessageResource::getNavigationBadge())->toBe('1');
});

it('offers a reply by email and WhatsApp in the language of the sender', function () {
    $message = Message::factory()->create(['email' => 'ayse@example.com', 'phone' => '+90 532 123 45 67', 'locale' => 'tr']);

    Livewire::test(ViewMessage::class, ['record' => $message->getRouteKey()])
        ->assertActionHasUrl('email', 'mailto:ayse@example.com?subject='.rawurlencode(__('site.contact.reply_subject', locale: 'tr')))
        ->assertActionHasUrl('whatsapp', 'https://wa.me/905321234567');

    $message->update(['phone' => null]);
    Livewire::test(ViewMessage::class, ['record' => $message->getRouteKey()])->assertActionHidden('whatsapp');
});

it('changes the status', function () {
    $message = Message::factory()->create();

    Livewire::test(ViewMessage::class, ['record' => $message->getRouteKey()])
        ->callAction('status', data: ['status' => MessageStatus::Replied->value])
        ->assertHasNoFormErrors();

    expect($message->refresh()->status)->toBe(MessageStatus::Replied);
});

it('finds messages by email and filters them by status', function () {
    $new = Message::factory()->create(['email' => 'find-me@example.com', 'status' => MessageStatus::New]);
    $archived = Message::factory()->create(['status' => MessageStatus::Archived]);

    Livewire::test(ListMessages::class)
        ->searchTable('find-me@')->assertCanSeeTableRecords([$new])->assertCanNotSeeTableRecords([$archived])
        ->searchTable()->filterTable('status', MessageStatus::Archived->value)
        ->assertCanSeeTableRecords([$archived])->assertCanNotSeeTableRecords([$new]);
});
