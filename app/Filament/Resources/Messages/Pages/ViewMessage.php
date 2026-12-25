<?php

namespace App\Filament\Resources\Messages\Pages;

use App\Enums\MessageStatus;
use App\Filament\Resources\Messages\MessageResource;
use App\Models\Message;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

/**
 * One message, with buttons that reply by email or WhatsApp and change its status.
 * رسالة واحدة، مع أزرار الرد بالبريد أو واتساب وتغيير الحالة
 */
class ViewMessage extends ViewRecord
{
    protected static string $resource = MessageResource::class;

    /**
     * Opening a new message marks it as read.
     * فتح رسالة جديدة يجعلها مقروءة
     */
    public function mount(int|string $record): void
    {
        parent::mount($record);

        if ($this->getRecord()->status === MessageStatus::New) {
            $this->getRecord()->update(['status' => MessageStatus::Read]);
        }
    }

    public function getTitle(): string
    {
        return $this->getRecord()->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('email')
                ->label(__('admin.actions.reply_email'))
                ->icon(Heroicon::OutlinedEnvelope)
                ->url(fn (Message $record) => "mailto:{$record->email}?subject=".rawurlencode(__('site.contact.reply_subject', locale: $record->locale))),
            Action::make('whatsapp')
                ->label(__('admin.actions.reply_whatsapp'))
                ->icon(Heroicon::OutlinedChatBubbleLeftEllipsis)
                ->color('gray')
                ->url(fn (Message $record) => $record->whatsappUrl())
                ->openUrlInNewTab()
                ->hidden(fn (Message $record) => $record->whatsappUrl() === null),
            Action::make('status')
                ->label(__('admin.actions.change_status'))
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('gray')
                ->fillForm(fn (Message $record) => ['status' => $record->status])
                ->schema([
                    Select::make('status')->options(MessageStatus::class)->required()->native(false),
                ])
                ->action(fn (Message $record, array $data) => $record->update(['status' => $data['status']])),
            DeleteAction::make(),
        ];
    }
}
