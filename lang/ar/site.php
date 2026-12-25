<?php

// Texts of the public site in Arabic. The content itself is edited in the panel. A word like :year is replaced by a value.
// The other languages have the same keys, and a test checks it.
// نصوص الموقع العام بالعربية، أما المحتوى نفسه فيُعدَّل من اللوحة، والكلمة التي قبلها نقطتان توضع مكانها قيمة
// اللغات الأخرى فيها المفاتيح نفسها، ويتأكد من ذلك اختبار

return [
    'skip' => 'انتقل إلى المحتوى',
    'menu' => 'أقسام السيرة الذاتية',
    'open_menu' => 'القائمة',
    'languages_menu' => 'لغة الموقع',
    'toggle_theme' => 'الوضع الداكن',
    'download_cv' => 'تحميل CV',
    'present' => 'الآن',
    'graduated' => 'تخرّج :year',
    'back_to_top' => 'إلى الأعلى',

    'nav' => [
        'technologies' => 'المهارات',
        'projects' => 'المشاريع',
        'experience' => 'الخبرة',
        'education' => 'التعليم',
        'contact' => 'التواصل',
    ],

    'headings' => [
        'about' => 'نبذة تعريفية',
        'technologies' => 'المهارات التقنية',
        'experience' => 'الخبرات المهنية',
        'certificates' => 'الشهادات والدورات',
        'projects' => 'المشاريع المميزة',
        'more_projects' => 'مشاريع إضافية وتجارب برمجية',
        'github' => 'نشاط البرمجة على GitHub',
        'education' => 'التعليم الأكاديمي',
        'skills' => 'مستوى المهارات والخبرة',
        'languages' => 'اللغات',
        'contact' => 'تواصل معي',
    ],

    'contact_links' => [
        'email' => 'البريد الإلكتروني',
        'phone' => 'الهاتف',
        'whatsapp' => 'واتساب',
        'location' => 'المدينة',
    ],

    'project' => [
        'visit' => 'زيارة الموقع',
        'source' => 'الكود على GitHub',
    ],

    'devices' => [
        'desktop' => 'الحاسوب',
        'tablet' => 'التابلت',
        'mobile' => 'الموبايل',
    ],

    'gallery' => [
        'pictures' => 'صور :title',
        'overview' => 'نظرة عامة',
        'enlarge' => 'تكبير الصورة',
        'previous' => 'الصورة السابقة',
        'next' => 'الصورة التالية',
        'close' => 'إغلاق',
    ],

    'certificate_file' => 'عرض الشهادة',

    'github' => [
        // The form of the text follows the number.
        // صيغة النص تتبع العدد
        'repositories' => '{1} مستودع عام واحد|{2} مستودعان عامان|[3,10] :count مستودعات عامة|[11,*] :count مستودعًا عامًا',
        'updated' => 'آخر تحديث :date',
        'profile' => 'كل المستودعات',
    ],

    'contact' => [
        'lead' => 'لديك مشروع أو فرصة عمل؟ اكتب لي هنا وسأرد عليك بالبريد، أو راسلني مباشرة على واتساب.',
        'name' => 'الاسم',
        'email' => 'البريد الإلكتروني',
        'phone' => 'الهاتف مع رمز الدولة',
        'optional' => 'اختياري',
        'body' => 'الرسالة',
        'send' => 'أرسل الرسالة',
        'sent' => 'وصلت رسالتك',
        'sent_text' => 'شكرًا لك، سأرد على بريدك في أقرب وقت.',
        'has_errors' => 'لم تُرسل الرسالة. صحّح الحقول المحددة ثم أعد الإرسال.',
        'too_many' => 'وصلت منك عدة رسائل خلال وقت قصير. حاول بعد عشر دقائق أو راسلني على واتساب.',
        'leave_empty' => 'اترك هذا الحقل فارغًا',
        'reply_subject' => 'رد على رسالتك',
    ],

    'footer' => 'بُني باستخدام Laravel و Filament',
];
