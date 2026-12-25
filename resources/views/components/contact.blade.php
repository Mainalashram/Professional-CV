{{--
    The contact section: links to reach the owner and the message form. After sending, a thank-you note takes the form's place.
    قسم التواصل: روابط التواصل ونموذج الرسالة، وبعد الإرسال تظهر رسالة شكر مكان النموذج

    Used in / يُستخدم في: cv/show
--}}
@props(['settings'])

@use('App\Http\Requests\StoreMessageRequest')
@use('App\Filament\Pages\SiteSettings')
@use('App\Support\BrandIcon')

<section class="contact on-ink" id="contact" aria-labelledby="contact-heading" data-topic="contact">
    <div class="container contact-grid">
        <div>
            <h2 id="contact-heading"><a href="#contact">{{ __('site.headings.contact') }}</a></h2>
            <p class="contact-lead">{{ __('site.contact.lead') }}</p>
            <ul class="contact-links">
                @if ($whatsapp = $settings->whatsappUrl())
                    <li><a class="tile" href="{{ $whatsapp }}" target="_blank" rel="noopener">{{ BrandIcon::svg('whatsapp') }}<span>{{ __('site.contact_links.whatsapp') }}</span></a></li>
                @endif
                @if ($settings->email)
                    <li><a class="tile" href="mailto:{{ $settings->email }}">{{ svg('heroicon-o-envelope', 'icon') }}<span><bdi dir="ltr">{{ $settings->email }}</bdi></span></a></li>
                @endif
                @if ($github = $settings->githubUrl())
                    <li><a class="tile" href="{{ $github }}" target="_blank" rel="noopener me">{{ BrandIcon::svg('github') }}<span>GitHub</span></a></li>
                @endif
                @foreach (array_filter($settings->social_links ?? []) as $network => $url)
                    <li><a class="tile" href="{{ $url }}" target="_blank" rel="noopener me">{{ BrandIcon::svg($network) }}<span>{{ SiteSettings::SOCIAL_NETWORKS[$network] ?? $network }}</span></a></li>
                @endforeach
            </ul>
        </div>

        @if (session('message_sent'))
            <div class="card notice" id="message" role="status">
                {{ svg('heroicon-o-check-circle', 'icon') }}
                <div>
                    <p class="notice-title">{{ __('site.contact.sent') }}</p>
                    <p>{{ __('site.contact.sent_text') }}</p>
                </div>
            </div>
        @else
            <form class="card contact-form" id="message" method="post" action="{{ route('messages.store') }}" data-contact-form>
                @csrf
                @if ($errors->any())
                    <p class="form-error" role="alert">{{ svg('heroicon-o-exclamation-circle', 'icon') }} {{ $errors->first('form') ?: __('site.contact.has_errors') }}</p>
                @endif
                <x-field name="name" :label="__('site.contact.name')" autocomplete="name" maxlength="120" />
                <x-field name="email" type="email" :label="__('site.contact.email')" autocomplete="email" maxlength="255" dir="ltr" />
                <x-field name="phone" type="tel" :label="__('site.contact.phone')" autocomplete="tel" maxlength="30" dir="ltr" optional />
                <x-field name="body" type="textarea" :label="__('site.contact.body')" minlength="10" maxlength="5000" />
                <div class="visually-hidden" aria-hidden="true">
                    <label>{{ __('site.contact.leave_empty') }} <input name="{{ StoreMessageRequest::HONEYPOT }}" type="text" tabindex="-1" autocomplete="off"></label>
                </div>
                <button class="button" type="submit">{{ __('site.contact.send') }} {{ svg('heroicon-o-paper-airplane', 'icon icon-directional icon-send') }}</button>
            </form>
        @endif
    </div>
</section>
