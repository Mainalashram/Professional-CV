<?php

namespace App\Notifications;

use App\Filament\Resources\Messages\MessageResource;
use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * The email the owner gets for each message. Its design is in resources/views/mail.
 * البريد الذي يصل إلى صاحب الموقع مع كل رسالة
 */
class MessageReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Message $message) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // "message" is reserved inside mail views.
        // اسم المتغير المعتاد محجوز داخل قوالب البريد، لذلك استُخدم اسم آخر
        return (new MailMessage)
            ->subject(__('mail.subject', ['name' => $this->message->name]))
            // Pressing Reply in the mailbox writes to the visitor.
            // زر الرد في البريد يكتب إلى الزائر مباشرة
            ->replyTo($this->message->email, $this->message->name)
            ->view('mail.message-received', [
                'received' => $this->message,
                'url' => MessageResource::getUrl('view', ['record' => $this->message]),
            ]);
    }
}
