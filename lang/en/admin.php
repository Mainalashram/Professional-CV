<?php

// Texts of the admin panel in English: menu, names of the fields, examples and hints.
// The other languages have the same keys, and a test checks it.
// نصوص لوحة التحكم بالإنجليزية: القائمة وأسماء الخانات والأمثلة والشروحات
// اللغات الأخرى فيها المفاتيح نفسها، ويتأكد من ذلك اختبار

return [
    'nav' => [
        'content' => 'CV content',
        'administration' => 'Administration',
        'view_site' => 'View site',
    ],

    'first_admin' => [
        'title' => 'There is no admin account yet',
        'text' => 'Create yours from a terminal in the project folder, then sign in here:',
    ],

    'dashboard' => [
        'new_messages' => 'New messages',
        'projects' => 'Projects shown',
        'certificates' => 'Certificates shown',
        'cv' => 'CV file',
        'cv_ready' => 'Up to date',
        'cv_outdated' => 'Needs an update',
        'cv_missing' => 'Not created yet',
        'latest_messages' => 'Latest messages',
        'no_messages' => 'No messages yet',
    ],

    'resources' => [
        'message' => ['singular' => 'message', 'plural' => 'Messages'],
        'project' => ['singular' => 'project', 'plural' => 'Projects'],
        'experience' => ['singular' => 'experience', 'plural' => 'Professional experience'],
        'education' => ['singular' => 'degree', 'plural' => 'Education'],
        'certificate' => ['singular' => 'certificate', 'plural' => 'Certificates & courses'],
        'technology' => ['singular' => 'technology', 'plural' => 'Technologies'],
        'skill' => ['singular' => 'skill', 'plural' => 'Skill levels'],
        'spoken_language' => ['singular' => 'language', 'plural' => 'Languages'],
    ],

    // The line under the title of each page.
    // السطر الذي تحت عنوان كل صفحة
    'descriptions' => [
        'message' => 'Messages from the contact form. You get an email for each one. From its page you can reply by email or WhatsApp and change its status.',
        'project' => 'Your work on the site and in the PDF, with pictures for each device. Featured projects come first with large pictures, the rest under additional projects. Drag to reorder.',
        'experience' => 'Where you have worked. Leave the end year empty if you still work there.',
        'education' => 'Your degrees, with details and the university logo.',
        'certificate' => 'Courses and professional certificates. Attach a file to show a link to it.',
        'technology' => 'The languages, frameworks and tools you use, each with an icon.',
        'skill' => 'Your fields with a proficiency percentage. Leave the percentage empty to show a skill without a bar.',
        'spoken_language' => 'The languages you speak and your level in each.',
    ],

    'message_status' => [
        'new' => 'New',
        'read' => 'Read',
        'replied' => 'Replied',
        'archived' => 'Archived',
    ],

    'sections' => [
        'sender' => 'Sender',
        'message' => 'Message',
        'links' => 'Links',
        'pictures' => 'Project pictures',
        'publishing' => 'Publishing',
    ],

    'actions' => [
        'reply_email' => 'Reply by email',
        'reply_whatsapp' => 'Reply on WhatsApp',
        'change_status' => 'Change status',
        'preview' => 'View on site',
    ],

    // Names of the fields. The panel finds each one by the name of its column.
    // أسماء الخانات، وتجد اللوحة كل اسم حسب اسم العمود
    'fields' => [
        'title' => 'Title',
        'name' => 'Name',
        'description' => 'Description',
        'tags' => 'Technologies used',
        'source_label' => 'Text of the code link',
        'note' => 'Short note',
        'live_url' => 'Address of the live site',
        'source_url' => 'Address of the code',
        'cover_image' => 'Main picture',
        'preview' => 'Picture',
        'is_featured' => 'Featured',
        'is_visible' => 'Shown on the site',
        'role' => 'Job title',
        'company' => 'Company',
        'period' => 'Period',
        'start_year' => 'Start year',
        'end_year' => 'End year',
        'degree' => 'Degree',
        'institution' => 'University',
        'location' => 'City',
        'details' => 'Details',
        'logo' => 'Logo',
        'issuer' => 'Issuer',
        'year' => 'Year',
        'file' => 'Certificate file',
        'icon' => 'Icon',
        'level' => 'Proficiency',
        'language_level' => 'Level',
        'email' => 'Email',
        'phone' => 'Phone',
        'locale' => 'Sender’s language',
        'body' => 'Message',
        'status' => 'Status',
        'created_at' => 'Sent',
    ],

    // Pale examples inside empty fields.
    // أمثلة باهتة داخل الخانات الفارغة
    'placeholders' => [
        'project_title' => 'e.g. E-Commerce Store Management System',
        'tags' => 'Type a technology and press Enter',
        'source_label' => 'e.g. Explore the code on GitHub',
        'note' => 'e.g. Private code',
        'role' => 'e.g. Laravel developer',
        'company' => 'e.g. Future Builders',
        'degree' => 'e.g. Bachelor’s Degree in Computer Engineering',
        'institution' => 'e.g. Kütahya Dumlupınar University',
        'location' => 'e.g. Kütahya, Turkey',
        'certificate' => 'e.g. Microsoft Excel',
        'issuer' => 'e.g. Udemy',
        'certificate_year' => 'e.g. 2022',
        'icon' => 'Choose an icon',
        'skill' => 'e.g. Databases (MySQL / MongoDB)',
        'language' => 'e.g. Turkish',
        'language_level' => 'e.g. Upper intermediate (B2)',
        'start_year' => 'e.g. 2018',
        'end_year' => 'Leave empty if it is ongoing',
        'image' => 'Drop a picture here or <span class="filepond--label-action">browse</span>',
    ],

    // Small hints under the fields.
    // شروحات صغيرة تحت الخانات
    'help' => [
        'pictures' => 'All optional. Upload each screenshot under the device it was taken on. The site shows it in a frame of that device, with a button to switch between devices. JPG, PNG or WebP up to 10 MB, converted to WebP in three sizes automatically.',
        'cover_image' => 'One picture that sums up the project. It is shown first and as it is, without a device frame.',
        'is_featured' => 'Appears with a large picture under "Featured Projects".',
        'start_year' => 'Leave empty to show only the year of graduation.',
        'skill_level' => 'From 1 to 100. Leave empty to show the skill without a bar.',
        'certificate_file' => 'PDF or picture up to 5 MB. Anyone can open the file and see everything in it.',
    ],

    'settings' => [
        'title' => 'Site settings',
        'save' => 'Save settings',
        'saved' => 'Settings saved',
        'tabs' => [
            'identity' => 'Identity',
            'contact' => 'Contact',
            'cv' => 'CV file',
            'appearance' => 'Appearance',
            'seo' => 'SEO',
        ],
        'fields' => [
            'name' => 'Name',
            'headline' => 'Professional title',
            'intro' => 'Introduction',
            'about' => 'About me',
            'location' => 'City',
            'photo' => 'Portrait',
            'favicon' => 'Browser icon',
            'email' => 'Email',
            'phone' => 'Phone',
            'whatsapp' => 'WhatsApp',
            'social_links' => 'GitHub and social networks',
            'github_username' => 'GitHub username',
            'cv_files' => 'PDF files for download',
            'brand' => 'Short name at the top of the site',
            'primary_color' => 'Main colour',
            'ink_color' => 'Dark colour',
            'paper_color' => 'Light colour',
            'seo_title' => 'Search engine title',
            'seo_description' => 'Search engine description',
            'og_image' => 'Sharing picture',
        ],
        'placeholders' => [
            'seo_title' => 'Leave empty to use the name and professional title',
            'seo_description' => 'The line under the title in Google, up to 160 characters',
        ],
        'help' => [
            'photo' => 'A clear upright picture. It is converted to WebP in three sizes automatically.',
            'favicon' => 'A square PNG, SVG or ICO up to 512 KB.',
            'email' => 'Shown on the site, and where messages from the contact form are sent.',
            'whatsapp' => 'International format, e.g. 905xxxxxxxxx',
            'github_username' => 'Used for the link to your account and for the coding activity section.',
            'cv_files' => 'One button creates a PDF in every language from what the site shows now. You can also upload your own file instead.',
            'cv_files_outdated' => 'The content changed after these files were created. Press "Update PDF files" so they match the site.',
            'cv_files_upload_only' => 'Upload a PDF for each language. Creating them automatically needs Chrome or Edge on the machine that runs the site.',
            'primary_color' => 'Buttons and links',
            'ink_color' => 'Text in light mode, background in dark mode and at the top of the page',
            'paper_color' => 'Background in light mode, text in dark mode',
            'og_image' => 'Shown when the site link is shared. Best size 1200×630',
        ],
        'low_contrast' => 'The light colour is too close to the dark one for text to be read. Choose two that are further apart.',
        'generate_cv' => 'Update PDF files',
        'generate_cv_confirm' => 'Creates a new file in every language from the saved content and replaces the current ones. This takes a few seconds. Save your changes on this page first.',
        'generate_cv_done' => 'The PDF files now match the site',
        'generate_cv_failed' => 'The PDF files were not created, and the previous ones are unchanged. The details are in storage/logs.',
    ],

    'backup' => [
        'title' => 'Backup',
        'heading' => 'Copy of the database',
        'description' => 'One file with everything written on the site: the CV, projects, settings, messages and accounts.',
        'notes' => [
            'Download a copy before any big change.',
            'It holds the details of people who wrote to you, so keep it private and never upload it to GitHub.',
            'Uploaded pictures and files are not inside it. They are in the folder storage/app/public.',
        ],
        'download' => 'Download a copy now',
    ],
];
