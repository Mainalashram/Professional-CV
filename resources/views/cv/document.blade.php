{{--
    The CV as two A4 pages. The CvPdf service prints it to the PDF files. Its design is in resources/css/document.css.
    السيرة كصفحتين للطباعة، ومنها تُنشأ ملفات السيرة للتحميل، وتصميمها في ملف تنسيق خاص بها

    Used in / يُستخدم في: app/Services/CvPdf.php
--}}
@use('App\Support\BrandIcon')
@use('App\Support\Theme')
@use('Illuminate\Support\Facades\Vite')

@php
    $nonce = Vite::cspNonce();
    // An address that only works on this computer has no place on a CV.
    // الرابط الذي يعمل على هذا الجهاز فقط لا يُكتب في السيرة
    $host = parse_url((string) config('app.url'), PHP_URL_HOST);
    $website = $host && ! in_array($host, ['localhost', '127.0.0.1'], true) && ! Str::endsWith($host, '.test') ? config('app.url') : null;
    $plainUrl = fn (string $url) => rtrim(preg_replace('#^https?://(www\.)?#', '', $url), '/');
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}" dir="{{ $dir }}">
<head>
    <meta charset="utf-8">
    {{-- An A4 page is 794 pixels wide. A phone shows it whole.
         عرض ورقة الطباعة بالبكسل، والهاتف يعرضها كاملة --}}
    <meta name="viewport" content="width=794">
    <meta name="robots" content="noindex">
    <title>{{ $settings->name }} | CV</title>
    <style @if ($nonce) nonce="{{ $nonce }}" @endif>:root{@foreach (Theme::variables() as $name => $value){{ $name }}:{{ $value }};@endforeach}{!! $styles !!}</style>
</head>
<body>
    {{-- The first page is a complete CV on its own. The projects follow on a page of theirs.
         الصفحة الأولى سيرة كاملة وحدها، والمشاريع في صفحة بعدها --}}
    <div class="sheet">
        {{-- Main column: about, experience, education and certificates
             العمود الرئيسي: النبذة والخبرة والتعليم والشهادات --}}
        <main>
            <h1>{{ $settings->name }}</h1>
            <p class="headline">{{ $settings->headline }}</p>

            <section>
                <h2>{{ __('site.headings.about') }}</h2>
                <div class="text">{!! Str::sanitizeHtml((string) $settings->about) !!}</div>
            </section>

            @if ($experiences->isNotEmpty())
                <section>
                    <h2>{{ __('site.headings.experience') }}</h2>
                    @foreach ($experiences as $experience)
                        <div class="entry">
                            <div class="entry-head"><h3>{{ $experience->role }}</h3><p class="period">{{ $experience->period() }}</p></div>
                            @if ($experience->company)<p class="entry-meta">{{ $experience->company }}</p>@endif
                            <div class="text">{!! Str::sanitizeHtml((string) $experience->description) !!}</div>
                        </div>
                    @endforeach
                </section>
            @endif

            @if ($education->isNotEmpty())
                <section>
                    <h2>{{ __('site.headings.education') }}</h2>
                    @foreach ($education as $degree)
                        <div class="entry">
                            <div class="entry-head"><h3>{{ $degree->degree }}</h3><p class="period">{{ $degree->period() }}</p></div>
                            <p class="entry-meta">{{ collect([$degree->institution, $degree->location])->filter()->implode(' · ') }}</p>
                            <div class="text">{!! Str::sanitizeHtml((string) $degree->details) !!}</div>
                        </div>
                    @endforeach
                </section>
            @endif

            @if ($certificates->isNotEmpty())
                <section>
                    <h2>{{ __('site.headings.certificates') }}</h2>
                    @foreach ($certificates as $certificate)
                        <div class="entry entry-short">
                            <div class="entry-head">
                                <p><strong>{{ $certificate->title }}</strong>@if ($certificate->issuer) <span class="entry-meta">· {{ $certificate->issuer }}</span>@endif</p>
                                @if ($certificate->year)<p class="period">{{ $certificate->year }}</p>@endif
                            </div>
                            <p class="text">{{ $certificate->description }}</p>
                        </div>
                    @endforeach
                </section>
            @endif
        </main>

        {{-- Side column: photo, contact details, skills, technologies and languages
             العمود الجانبي: الصورة والتواصل والمهارات والتقنيات واللغات --}}
        <aside>
            @if ($photo)
                <img class="photo" src="{{ $photo }}" alt="">
            @endif

            <section>
                <h2>{{ __('site.headings.contact') }}</h2>
                <ul class="contact">
                    @if ($settings->phone)<li>{{ svg('heroicon-o-phone', 'icon') }}<a href="tel:{{ preg_replace('/[^\d+]/', '', $settings->phone) }}"><bdi dir="ltr">{{ $settings->phone }}</bdi></a></li>@endif
                    @if ($settings->email)<li>{{ svg('heroicon-o-envelope', 'icon') }}<a href="mailto:{{ $settings->email }}"><bdi dir="ltr">{{ $settings->email }}</bdi></a></li>@endif
                    @if ($settings->location)<li>{{ svg('heroicon-o-map-pin', 'icon') }}<span>{{ $settings->location }}</span></li>@endif
                    @if ($website)<li>{{ svg('heroicon-o-globe-alt', 'icon') }}<a href="{{ $website }}"><bdi dir="ltr">{{ $plainUrl($website) }}</bdi></a></li>@endif
                    @if ($github = $settings->githubUrl())<li>{{ BrandIcon::svg('github') }}<a href="{{ $github }}"><bdi dir="ltr">{{ $plainUrl($github) }}</bdi></a></li>@endif
                    @if ($linkedin = $settings->social_links['linkedin'] ?? null)<li>{{ BrandIcon::svg('linkedin') }}<a href="{{ $linkedin }}"><bdi dir="ltr">{{ $plainUrl($linkedin) }}</bdi></a></li>@endif
                </ul>
            </section>

            @if ($skills->isNotEmpty())
                <section>
                    <h2>{{ __('site.headings.skills') }}</h2>
                    <ul class="skills">
                        @foreach ($skills as $skill)
                            <li>
                                <span>{{ $skill->name }}</span>
                                @if ($skill->level)
                                    <bdi dir="ltr">{{ $skill->level }}%</bdi>
                                    {{-- Twenty blocks of 5% each, as on the site
                                         عشرون مربعًا، كل واحد يساوي خمسة بالمئة --}}
                                    <svg viewBox="0 0 100 3.2" aria-hidden="true">
                                        @foreach (range(0, 19) as $block)
                                            <rect x="{{ $block * 5 + 0.4 }}" width="4.2" height="3.2" rx="0.4" @if (($block + 1) * 5 <= $skill->level + 2) class="filled" @endif />
                                        @endforeach
                                    </svg>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($technologies->isNotEmpty())
                <section>
                    <h2>{{ __('site.headings.technologies') }}</h2>
                    <ul class="technologies">
                        @foreach ($technologies as $technology)
                            <li><bdi dir="ltr">{{ $technology }}</bdi></li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($languages->isNotEmpty())
                <section>
                    <h2>{{ __('site.headings.languages') }}</h2>
                    <ul class="languages">
                        @foreach ($languages as $language)
                            <li><strong>{{ $language->name }}</strong> <span>{{ $language->level }}</span></li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </aside>
    </div>

    {{-- Second page: the projects
         الصفحة الثانية: المشاريع --}}
    @if ($featured->isNotEmpty() || $additional->isNotEmpty())
        <div class="portfolio">
            <p class="portfolio-head"><strong>{{ $settings->name }}</strong><span>{{ $settings->headline }}</span></p>

            @foreach (['projects' => $featured, 'more_projects' => $additional] as $heading => $projects)
                @if ($projects->isNotEmpty())
                    <section>
                        <h2>{{ __("site.headings.{$heading}") }}</h2>
                        <div class="projects">
                            @foreach ($projects as $project)
                                <article class="project">
                                    <h3>{{ $project->title }}</h3>
                                    @if ($project->tags)<p class="tags"><bdi>{{ implode(' · ', $project->tags) }}</bdi></p>@endif
                                    <div class="text">{!! Str::sanitizeHtml((string) $project->description) !!}</div>
                                    @if ($url = $project->live_url ?: $project->source_url)
                                        <p class="project-link">{{ $project->live_url ? svg('heroicon-o-globe-alt', 'icon') : BrandIcon::svg('github') }}<a href="{{ $url }}"><bdi dir="ltr">{{ $plainUrl($url) }}</bdi></a></p>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        </div>
    @endif
</body>
</html>
