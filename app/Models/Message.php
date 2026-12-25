<?php

namespace App\Models;

use App\Enums\MessageStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A message from the contact form.
 * رسالة وصلت من نموذج التواصل
 */
class Message extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone', 'body', 'locale', 'status'];

    protected $attributes = ['status' => MessageStatus::New->value];

    protected function casts(): array
    {
        return ['status' => MessageStatus::class];
    }

    /**
     * The link that opens a WhatsApp chat with the sender.
     * رابط يفتح محادثة واتساب مع المرسل
     */
    public function whatsappUrl(): ?string
    {
        $number = preg_replace('/\D/', '', (string) $this->phone);

        // Without a country code the link would open a stranger's chat.
        // بدون رمز الدولة قد يفتح الرابط محادثة شخص آخر
        return preg_match('/^\s*(\+|00)/', (string) $this->phone) && strlen($number) >= 8 ? 'https://wa.me/'.ltrim($number, '0') : null;
    }
}
