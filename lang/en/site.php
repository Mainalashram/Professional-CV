<?php

// Texts of the public site in English. The content itself is edited in the panel. A word like :year is replaced by a value.
// The other languages have the same keys, and a test checks it.
// نصوص الموقع العام بالإنجليزية، أما المحتوى نفسه فيُعدَّل من اللوحة، والكلمة التي قبلها نقطتان توضع مكانها قيمة
// اللغات الأخرى فيها المفاتيح نفسها، ويتأكد من ذلك اختبار

return [
    'skip' => 'Skip to content',
    'menu' => 'CV sections',
    'open_menu' => 'Menu',
    'languages_menu' => 'Site language',
    'toggle_theme' => 'Dark mode',
    'download_cv' => 'Download CV',
    'present' => 'Present',
    'graduated' => 'Graduated :year',
    'back_to_top' => 'Back to top',

    'nav' => [
        'technologies' => 'Skills',
        'projects' => 'Projects',
        'experience' => 'Experience',
        'education' => 'Education',
        'contact' => 'Contact',
    ],

    'headings' => [
        'about' => 'About Me',
        'technologies' => 'Technical Skills',
        'experience' => 'Professional Experience',
        'certificates' => 'Certificates & Courses',
        'projects' => 'Featured Projects',
        'more_projects' => 'Additional Projects & Coding Experiments',
        'github' => 'Coding Activity on GitHub',
        'education' => 'Academic Education',
        'skills' => 'Skill & Experience Level',
        'languages' => 'Languages',
        'contact' => 'Contact Me',
    ],

    'contact_links' => [
        'email' => 'Email',
        'phone' => 'Phone',
        'whatsapp' => 'WhatsApp',
        'location' => 'City',
    ],

    'project' => [
        'visit' => 'Visit website',
        'source' => 'Code on GitHub',
    ],

    'devices' => [
        'desktop' => 'Desktop',
        'tablet' => 'Tablet',
        'mobile' => 'Mobile',
    ],

    'gallery' => [
        'pictures' => 'Pictures of :title',
        'overview' => 'Overview',
        'enlarge' => 'Enlarge picture',
        'previous' => 'Previous picture',
        'next' => 'Next picture',
        'close' => 'Close',
    ],

    'certificate_file' => 'View certificate',

    'github' => [
        // The form of the text follows the number.
        // صيغة النص تتبع العدد
        'repositories' => '{1} :count public repository|[2,*] :count public repositories',
        'updated' => 'Last updated :date',
        'profile' => 'All repositories',
    ],

    'contact' => [
        'lead' => 'Do you have a project or a job opportunity? Write to me here and I will answer by email, or message me directly on WhatsApp.',
        'name' => 'Name',
        'email' => 'Email',
        'phone' => 'Phone with country code',
        'optional' => 'optional',
        'body' => 'Message',
        'send' => 'Send message',
        'sent' => 'Your message has arrived',
        'sent_text' => 'Thank you. I will reply to your email as soon as possible.',
        'has_errors' => 'The message was not sent. Correct the marked fields and send it again.',
        'too_many' => 'Several messages arrived from you in a short time. Try again in ten minutes or write to me on WhatsApp.',
        'leave_empty' => 'Leave this field empty',
        'reply_subject' => 'Re: your message',
    ],

    'footer' => 'Built with Laravel and Filament',
];
