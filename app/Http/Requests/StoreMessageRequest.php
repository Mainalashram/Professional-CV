<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * The rules of the contact form. The controller only gets a message that passes them.
 * قواعد نموذج التواصل، ولا تصل إلى المتحكم إلا رسالة نجحت فيها كلها
 */
class StoreMessageRequest extends FormRequest
{
    /**
     * Hidden from visitors, so whatever is typed into it comes from a bot.
     * خانة لا يراها الزائر، فكل ما يُكتب فيها يأتي من برنامج آلي
     */
    public const HONEYPOT = 'website';

    public function isHuman(): bool
    {
        return blank($this->input(self::HONEYPOT));
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            // Digits, spaces and the signs of a phone number only.
            // أرقام ومسافات وعلامات رقم الهاتف فقط
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[\d\s()+.-]+$/'],
            'body' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    /**
     * Messages are stored as plain text: markup is removed before validation.
     * الرسائل تُحفظ كنص عادي، وتُحذف منها الوسوم قبل الفحص
     */
    protected function prepareForValidation(): void
    {
        $this->merge(collect($this->only(['name', 'email', 'phone', 'body']))
            ->filter(fn (mixed $value) => is_string($value))
            ->map(fn (string $value) => trim(strip_tags($value)))
            ->all());
    }

    /**
     * Returns to the form after a validation error.
     * عند وجود خطأ يعود الزائر إلى مكان النموذج في الصفحة
     */
    protected function getRedirectUrl(): string
    {
        return route('home').'#message';
    }
}
