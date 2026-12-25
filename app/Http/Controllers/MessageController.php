<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;
use App\Notifications\MessageReceived;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;

/**
 * Receives the contact form: saves the message, emails the owner and returns to the page with a thank-you note.
 * يستقبل نموذج التواصل: يحفظ الرسالة ويرسل بريدًا إلى صاحب الموقع، ثم يعود إلى الصفحة مع رسالة شكر
 */
class MessageController extends Controller
{
    public function store(StoreMessageRequest $request): RedirectResponse
    {
        // Only bots fill the hidden field. They get the usual answer, so they do not learn to leave it empty.
        // الخانة المخفية لا تملؤها إلا البرامج الآلية، فترى الرد المعتاد ولا تُحفظ رسالتها
        if ($request->isHuman()) {
            $this->notifyOwner(Message::query()->create([...$request->validated(), 'locale' => app()->getLocale()]));
        }

        return to_route('home')->with('message_sent', true)->withFragment('message');
    }

    /**
     * The message is already saved, so a mail problem is only reported to the log.
     * الرسالة محفوظة قبل هذه الخطوة، فإذا فشل البريد يُكتب الخطأ في السجل فقط
     */
    private function notifyOwner(Message $message): void
    {
        if (filled($email = setting('email'))) {
            rescue(fn () => Notification::route('mail', $email)
                ->notify((new MessageReceived($message))->locale(config('app.default_locale'))));
        }
    }
}
