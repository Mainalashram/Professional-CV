{{--
    The home page of the site. It puts all sections of the CV in order; each part is a file in the components folder.
    الصفحة الرئيسية للموقع: ترتّب أقسام السيرة، وكل جزء منها ملف في مجلد المكوّنات

    Used in / يُستخدم في: app/Http/Controllers/CvController.php
--}}
@use('App\Support\BrandIcon')

@php
    $whatsapp = $settings->whatsappUrl();
    $githubUrl = $settings->githubUrl();
    $social = array_filter($settings->social_links ?? []);
    // What search engines learn about the owner.
    // ما تعرفه محركات البحث عن صاحب السيرة
    $person = array_filter([
        '@type' => 'Person',
        'name' => $settings->name,
        'alternateName' => array_values(array_diff(array_unique($settings->getTranslations('name')), [$settings->name])),
        'jobTitle' => $settings->headline,
        'description' => $settings->intro,
        'image' => $settings->fileUrl('og_image'),
        'url' => url()->current(),
        'email' => $settings->email,
        'telephone' => $settings->phone,
        'address' => $settings->location,
        'sameAs' => array_values(array_filter([$githubUrl, ...array_values($social)])),
        'knowsAbout' => $technologies->pluck('name')->all(),
        'knowsLanguage' => $languages->pluck('name')->all(),
        'alumniOf' => $education->reject->isCurrent()->pluck('institution')->filter()->map(fn (string $name) => ['@type' => 'CollegeOrUniversity', 'name' => $name])->values()->all(),
    ]);
    // The menu leads only to sections that are on the page.
    // القائمة تعرض الأقسام الموجودة في الصفحة فقط
    $sections = array_keys(array_filter([
        'technologies' => $technologies->isNotEmpty() || $skills->isNotEmpty(),
        'projects' => $featured->isNotEmpty(),
        'experience' => $experiences->isNotEmpty(),
        'education' => $education->isNotEmpty(),
        'contact' => true,
    ]));
@endphp

<x-layout :$settings>
    <x-slot:head>
        <x-json-ld :data="['@context' => 'https://schema.org', '@type' => 'ProfilePage', 'inLanguage' => app()->getLocale(), 'mainEntity' => $person]" />
    </x-slot:head>

    <x-site-header :$settings :$sections />

    <main id="main">
        {{-- First screen: name, title, buttons, portrait and the code window
             الشاشة الأولى: الاسم والمسمّى والأزرار والصورة ونافذة الكود --}}
        <div class="hero on-ink">
            <div class="container hero-grid">
                <div class="hero-text">
                    <h1>{{ $settings->name }}</h1>
                    {{-- The word joiner keeps "Full-Stack" on one line.
                         هذا الرمز يمنع انقسام الكلمة على سطرين --}}
                    <p class="hero-headline">{{ str_replace('-', "-\u{2060}", (string) $settings->headline) }}</p>
                    <p class="hero-intro">{{ $settings->intro }}</p>
                    <ul class="actions">
                        <li><a class="button" href="{{ route('cv') }}">{{ svg('heroicon-o-arrow-down-tray', 'icon icon-down') }} {{ __('site.download_cv') }}</a></li>
                        @if ($whatsapp)
                            <li><a class="button button-quiet" href="{{ $whatsapp }}" target="_blank" rel="noopener">{{ BrandIcon::svg('whatsapp') }} {{ __('site.contact_links.whatsapp') }}</a></li>
                        @endif
                        @if ($githubUrl)
                            <li><a class="button button-quiet" href="{{ $githubUrl }}" target="_blank" rel="noopener">{{ BrandIcon::svg('github') }} GitHub</a></li>
                        @endif
                    </ul>
                </div>
                <div class="hero-visual">
                    @if ($settings->photo)
                        <div class="portrait">
                            <x-picture :src="$settings->photo" :alt="$settings->name" sizes="(min-width: 60rem) 24rem, (min-width: 44rem) 40vw, 88vw" loading="eager" />
                        </div>
                    @endif
                    <x-editor :$settings :$technologies :$experiences />
                </div>
            </div>
        </div>

        {{-- About the owner, with location, phone and email
             النبذة التعريفية مع المكان والهاتف والبريد --}}
        <x-section id="about" :heading="__('site.headings.about')">
            <div class="prose prose-lead">{!! Str::sanitizeHtml((string) $settings->about) !!}</div>
            <ul class="tiles">
                @if ($settings->location)
                    <li class="tile">{{ svg('heroicon-o-map-pin', 'icon') }}<span><small>{{ __('site.contact_links.location') }}</small> {{ $settings->location }}</span></li>
                @endif
                @if ($settings->phone)
                    <li><a class="tile" href="tel:{{ preg_replace('/[^\d+]/', '', $settings->phone) }}">{{ svg('heroicon-o-phone', 'icon') }}<span><small>{{ __('site.contact_links.phone') }}</small> <bdi dir="ltr">{{ $settings->phone }}</bdi></span></a></li>
                @endif
                @if ($settings->email)
                    <li><a class="tile" href="mailto:{{ $settings->email }}">{{ svg('heroicon-o-envelope', 'icon') }}<span><small>{{ __('site.contact_links.email') }}</small> <bdi dir="ltr">{{ $settings->email }}</bdi></span></a></li>
                @endif
            </ul>
        </x-section>

        {{-- Technologies with their logos, then the skill bars
             التقنيات مع شعاراتها، ثم أشرطة المهارات --}}
        @if ($technologies->isNotEmpty() || $skills->isNotEmpty())
            <x-section id="technologies" :heading="__('site.headings.technologies')" band>
                @if ($technologies->isNotEmpty())
                    <ul class="technologies">
                        @foreach ($technologies as $technology)
                            <li>{{ BrandIcon::svg($technology->icon, inBrandColor: true) }} <bdi dir="ltr">{{ $technology->name }}</bdi></li>
                        @endforeach
                    </ul>
                @endif
                @if ($skills->isNotEmpty())
                    <h3 class="subheading">{{ __('site.headings.skills') }}</h3>
                    <ul class="skills">
                        @foreach ($skills as $skill)
                            <li data-animate>
                                <span class="skill-name" id="skill-{{ $skill->id }}">{{ $skill->name }}</span>
                                @if ($skill->level)
                                    <bdi class="skill-level" dir="ltr" aria-hidden="true" data-count="{{ $skill->level }}">{{ $skill->level }}%</bdi>
                                    <svg class="skill-bar" viewBox="0 0 100 1" preserveAspectRatio="none" role="meter" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $skill->level }}" aria-labelledby="skill-{{ $skill->id }}">
                                        <rect class="skill-track" width="100" height="1" />
                                        <rect class="skill-fill" width="{{ $skill->level }}" height="1" />
                                    </svg>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-section>
        @endif

        {{-- Featured projects: the first one is large, the others are in a grid
             المشاريع المميزة: الأول كبير والباقي في شبكة --}}
        @if ($featured->isNotEmpty())
            <section class="projects on-ink" id="projects" aria-labelledby="projects-heading" data-topic="projects">
                <div class="container">
                    <h2 id="projects-heading"><a href="#projects">{{ __('site.headings.projects') }}</a></h2>
                    <x-project :project="$featured->first()" lead />
                    @if ($featured->count() > 1)
                        <div class="project-grid">
                            @foreach ($featured->skip(1) as $project)
                                <x-project :$project />
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @endif

        {{-- Additional projects and coding experiments
             المشاريع الإضافية والتجارب البرمجية --}}
        @if ($additional->isNotEmpty())
            <section class="projects" id="more-projects" aria-labelledby="more-projects-heading" data-topic="projects">
                <div class="container">
                    <h2 id="more-projects-heading"><a href="#more-projects">{{ __('site.headings.more_projects') }}</a></h2>
                    <div class="project-grid">
                        @foreach ($additional as $project)
                            <x-project :$project />
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- Professional experience
             الخبرات المهنية --}}
        @if ($experiences->isNotEmpty())
            <x-section id="experience" :heading="__('site.headings.experience')" band>
                <ol class="cards">
                    @foreach ($experiences as $experience)
                        <li class="card">
                            <div class="card-head">
                                <div>
                                    <h3>{{ $experience->role }}</h3>
                                    @if ($experience->company)
                                        <p class="card-meta">{{ svg('heroicon-o-building-office-2', 'icon') }} {{ $experience->company }}</p>
                                    @endif
                                </div>
                                <x-period :of="$experience" />
                            </div>
                            <div class="prose prose-duties">{!! Str::sanitizeHtml((string) $experience->description) !!}</div>
                        </li>
                    @endforeach
                </ol>
            </x-section>
        @endif

        {{-- Academic education
             التعليم الأكاديمي --}}
        @if ($education->isNotEmpty())
            <x-section id="education" :heading="__('site.headings.education')">
                <ol class="cards">
                    @foreach ($education as $degree)
                        <li class="card">
                            <div class="card-head">
                                @if ($degree->logo)
                                    <span class="card-logo"><x-picture :src="$degree->logo" sizes="4rem" /></span>
                                @endif
                                <div>
                                    <h3>{{ $degree->degree }}</h3>
                                    <p class="card-meta">{{ collect([$degree->institution, $degree->location])->filter()->implode(' · ') }}</p>
                                </div>
                                <x-period :of="$degree" />
                            </div>
                            @if ($degree->details)
                                <div class="prose">{!! Str::sanitizeHtml((string) $degree->details) !!}</div>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </x-section>
        @endif

        {{-- Certificates and courses, with a button that opens the file
             الشهادات والدورات، مع زر يفتح ملف الشهادة --}}
        @if ($certificates->isNotEmpty())
            <x-section id="certificates" :heading="__('site.headings.certificates')" topic="education" band>
                <ul class="cards">
                    @foreach ($certificates as $certificate)
                        <li class="card certificate">
                            @if ($certificate->year)<p class="period">{{ $certificate->year }}</p>@endif
                            <div>
                                <h3>{{ $certificate->title }}</h3>
                                <p class="card-meta">{{ $certificate->issuer }}</p>
                                @if ($certificate->description)<p class="card-text">{{ $certificate->description }}</p>@endif
                            </div>
                            @if ($file = $certificate->fileUrl())
                                <a class="button button-quiet button-small" href="{{ $file }}" target="_blank" rel="noopener">{{ svg('heroicon-o-document-text', 'icon') }} {{ __('site.certificate_file') }}<span class="visually-hidden">: {{ $certificate->title }}</span></a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </x-section>
        @endif

        {{-- Spoken languages and their level
             اللغات ومستوى كل لغة --}}
        @if ($languages->isNotEmpty())
            <x-section id="languages" :heading="__('site.headings.languages')" topic="education">
                <dl class="languages">
                    @foreach ($languages as $language)
                        <div class="card"><dt>{{ $language->name }}</dt><dd>{{ $language->level }}</dd></div>
                    @endforeach
                </dl>
            </x-section>
        @endif

        {{-- Recent GitHub activity, left out when GitHub does not answer
             النشاط البرمجي الأخير، ويختفي القسم إذا لم تصل بياناته --}}
        @if ($github)
            <x-github :$github :url="$githubUrl" />
        @endif

        {{-- Contact links and the message form
             روابط التواصل ونموذج الرسالة --}}
        <x-contact :$settings />
    </main>

    <x-site-footer :$settings />
    <x-viewer />
</x-layout>
