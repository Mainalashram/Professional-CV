{{--
    The email the owner receives for each message from the contact form.
    Email clients ignore stylesheets and web fonts, so styles are inline and the colours come from the site settings.
    البريد الذي يصل إلى صاحب الموقع مع كل رسالة من نموذج التواصل
    برامج البريد تتجاهل ملفات التنسيق، لذلك كُتب التنسيق داخل العناصر نفسها

    Used in / يُستخدم في: app/Notifications/MessageReceived.php
--}}
@php
    $locale = app()->getLocale();
    $dir = config("app.locales.{$locale}.dir");
    ['--ink' => $ink, '--paper' => $paper, '--accent' => $accent, '--on-accent' => $onAccent] = App\Support\Theme::variables();
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ __('mail.heading') }}</title>
</head>
<body style="margin: 0; padding: 0; background: {{ $paper }}; color: {{ $ink }}; font-family: Tahoma, Arial, sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center" style="padding: 32px 16px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" dir="{{ $dir }}" style="max-width: 600px; text-align: {{ $dir === 'rtl' ? 'right' : 'left' }}; font-size: 16px; line-height: 1.7;">
                <tr>
                    <td>
                        <h1 style="margin: 0 0 24px; font-size: 22px; line-height: 1.4;">{{ __('mail.heading') }}</h1>
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size: 15px;">
                            @foreach (['name', 'email', 'phone'] as $field)
                                @if (filled($received->{$field}))
                                    <tr>
                                        <td style="padding: 4px 0; width: 35%; vertical-align: top;">{{ __("site.contact.{$field}") }}</td>
                                        <td style="padding: 4px 0; vertical-align: top; font-weight: bold;"><bdi>{{ $received->{$field} }}</bdi></td>
                                    </tr>
                                @endif
                            @endforeach
                        </table>
                        <p style="margin: 24px 0; padding: 16px 0; border-top: 1px solid #d5d9e2; border-bottom: 1px solid #d5d9e2; white-space: pre-line;" dir="auto">{{ $received->body }}</p>
                        <p style="margin: 0 0 24px; font-size: 14px;">{{ __('mail.reply_hint') }}</p>
                        <a href="{{ $url }}" style="display: inline-block; padding: 12px 24px; border-radius: 8px; background: {{ $accent }}; color: {{ $onAccent }}; font-weight: bold; text-decoration: none;">{{ __('mail.open') }}</a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
