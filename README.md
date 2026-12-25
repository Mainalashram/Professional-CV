# Professional CV

<!--
السيرة الذاتية الاحترافية
-->

[![Tests](https://github.com/MainAlashram/Professional-CV/actions/workflows/tests.yml/badge.svg)](https://github.com/MainAlashram/Professional-CV/actions/workflows/tests.yml)

<!--
شارة الاختبارات: تظهر خضراء على جيت هاب عندما تنجح كل الاختبارات
-->

My CV as a Laravel application: a public site in Arabic, English and Turkish, a designed PDF in each language, and an admin panel that controls all of it.

<!--
سيرتي الذاتية كتطبيق لارافيل: موقع عام بالعربية والإنجليزية والتركية
وملف سيرة مصمَّم بكل لغة، ولوحة تحكم تدير كل ذلك
-->

| | |
|---|---|
| ![The site in English](docs/images/site.webp) | ![A project in Arabic, with buttons for its desktop, tablet and phone screenshots](docs/images/site-ar-dark.webp) |
| ![Uploading screenshots for each device in the admin panel](docs/images/panel.webp) | ![Both pages of the PDF](docs/images/pdf.webp) |

<!--
أربع صور: الموقع بالإنجليزية، ومشروع بالعربية مع أزرار لصور الحاسوب والتابلت والهاتف
ورفع صور كل جهاز من لوحة التحكم، وصفحتا ملف السيرة
-->

## Features

**Site**

- Arabic (right to left), English and Turkish, each with its own address, title, description and `hreflang` links
- Light and dark, following the device until the visitor chooses
- Project screenshots in desktop, tablet and phone frames, with buttons to switch between them and a full-size viewer
- Usable with the keyboard, without JavaScript and with reduced motion
- Contact form with a honeypot and rate limiting. Messages arrive in the panel and by email
- Recent GitHub work, fetched on the server and cached, so visitors never wait for it

<!--
المزايا: الموقع
1. العربية من اليمين إلى اليسار والإنجليزية والتركية، ولكل لغة رابطها وعنوانها ووصفها
2. وضع فاتح وداكن يتبع إعداد الجهاز حتى يختار الزائر
3. صور المشاريع داخل إطار حاسوب وتابلت وهاتف، مع أزرار للتبديل وعرض بالحجم الكامل
4. يعمل بلوحة المفاتيح، وبدون جافاسكربت، ومع تقليل الحركة
5. نموذج تواصل محمي من الرسائل المزعجة، وتصل الرسائل إلى اللوحة والبريد
6. آخر الأعمال على جيت هاب، يجلبها الخادم ويحفظها، فلا ينتظرها الزائر
-->

**CV as PDF**

- Two A4 pages: photo, contact details and skills in a side column next to the experience, then the projects
- Selectable text, created from the same content as the site with one click or `php artisan cv:pdf`
- The dashboard says when the files no longer match the site

<!--
ملف السيرة
1. صفحتان للطباعة: الصورة ومعلومات التواصل والمهارات في عمود جانبي بجانب الخبرة، ثم المشاريع
2. نص قابل للنسخ، يُنشأ من محتوى الموقع نفسه بضغطة زر أو بأمر واحد
3. لوحة التحكم تنبّهك عندما لا تعود الملفات مطابقة للموقع
-->

**Admin panel**

- Projects, experience, education, certificates, technologies, skills, languages and messages, with drag-and-drop ordering
- Screenshots of a project uploaded by device, several at once
- Name, photo, contact details, colours, CV files and SEO in one settings page
- Every uploaded picture becomes WebP in three sizes
- Database backup as a download
- In Arabic, English and Turkish, like the site

<!--
لوحة التحكم
1. المشاريع والخبرات والتعليم والشهادات والتقنيات والمهارات واللغات والرسائل، مع ترتيب بالسحب
2. رفع صور المشروع حسب الجهاز، أكثر من صورة معًا
3. الاسم والصورة والتواصل والألوان وملفات السيرة وإعدادات محركات البحث في صفحة واحدة
4. كل صورة تُرفع تتحول إلى صيغة خفيفة بثلاثة مقاسات
5. تنزيل نسخة من قاعدة البيانات
6. بالعربية والإنجليزية والتركية مثل الموقع
-->

## Built with

Laravel 13, Filament 5, Blade, plain CSS and JavaScript, Vite, SQLite or MySQL, Pest.

<!--
التقنيات المستخدمة في بناء المشروع
-->

## Run it

You need PHP 8.4 or newer (with `gd`, `intl`, `zip`, `fileinfo` and `pdo_sqlite` or `pdo_mysql`), Composer 2, Node.js 22.12 or newer, and Chrome or Edge for the PDF files.

<!--
التشغيل: ما يلزم تثبيته على الجهاز قبل البدء، والمتصفح مطلوب لإنشاء ملفات السيرة
-->

```bash
git clone https://github.com/MainAlashram/Professional-CV.git
cd Professional-CV
composer install
php artisan site:install
php artisan serve
```

`site:install` asks for the address, the database and the admin account. It then writes `.env`, creates the database, adds the content, builds the assets and creates the PDF files. The panel is at `/admin`.

<!--
الأوامر أعلاه بالترتيب: نسخ المشروع، ثم الدخول إلى مجلده، ثم تثبيت المكتبات، ثم تجهيز الموقع، ثم تشغيله
أمر التجهيز يسألك عن الرابط وقاعدة البيانات وحساب المدير، ثم ينشئ كل شيء ويضيف المحتوى
-->

| Command | What it does |
|---|---|
| `php artisan site:install` | Sets up the site. Every question has an option, see `--help` |
| `php artisan app:create-admin` | Adds an account for the panel |
| `php artisan cv:pdf` | Creates the PDF files again |
| `php artisan test --parallel` | Runs the tests |
| `vendor/bin/pint` | Formats the code |

<!--
جدول الأوامر بالترتيب
1. تجهيز الموقع كاملًا
2. إضافة حساب للوحة التحكم
3. إنشاء ملفات السيرة من جديد
4. تشغيل الاختبارات
5. ترتيب شكل الكود
-->

## How it works

- **PDF.** PHP's PDF libraries do not join Arabic letters correctly, so [`CvPdf`](app/Services/CvPdf.php) prints a Blade view with an installed browser. A hash of the content is part of each file name, which is how the panel knows that a file is out of date.
- **Pictures.** [`ImageService`](app/Services/ImageService.php) writes WebP files 480, 1000 and 1920 pixels wide, never enlarges, and removes metadata such as the place a photo was taken. Replaced files are deleted from the disk.
- **Colours.** Three colours come from the panel. [`Theme`](app/Support/Theme.php) derives the rest and keeps text above the WCAG contrast of 4.5:1. The settings page refuses combinations that cannot be read.
- **Translations.** Content is stored as JSON per language with [laravel-translatable](https://github.com/spatie/laravel-translatable). A missing translation falls back to Arabic.
- **Privacy and security.** Fonts and scripts are served by the site itself, and a content security policy blocks everything else. Text from the editor is sanitized, and debug output is always off in production.
- **First content.** [`database/seeders/data/cv.php`](database/seeders/data/cv.php) fills an empty database once. After that the panel is the source.

<!--
كيف يعمل
1. ملف السيرة: المكتبات المعتادة لا تصل الحروف العربية بشكل صحيح، لذلك يطبعه متصفح مثبّت على الجهاز
   وفي اسم كل ملف رمز من محتواه، وبه تعرف اللوحة أن الملف صار قديمًا
2. الصور: تُحفظ بثلاثة مقاسات ولا تُكبَّر، وتُحذف منها معلومات مثل مكان التصوير، ويُحذف الملف القديم عند استبداله
3. الألوان: ثلاثة ألوان تختارها من اللوحة والباقي يُحسب منها، ولا تُقبل ألوان تجعل النص صعب القراءة
4. الترجمة: كل نص محفوظ بكل لغة، وإذا نقصت ترجمة ظهر النص العربي
5. الخصوصية والأمان: الموقع لا يحمّل شيئًا من مواقع أخرى، وينظّف النصوص، ولا يعرض تفاصيل الأخطاء للزوار
6. المحتوى الأول: ملف يملأ القاعدة الفارغة مرة واحدة، وبعدها تكون اللوحة هي المصدر
-->

## Deploying

1. Point the web root at `public/`.
2. Run `composer install --no-dev` and `php artisan site:install`, then set `APP_ENV=production` in `.env`.
3. Set the `MAIL_*` values to receive messages by email.
4. Run `php artisan optimize`.

<!--
النشر على استضافة
1. وجّه النطاق إلى المجلد العام
2. ثبّت المكتبات وجهّز الموقع، ثم حوّل الإعداد إلى وضع النشر
3. اكتب إعدادات البريد لتصلك الرسائل
4. نفّذ أمر التسريع الأخير
-->

If the server has no Chrome or Edge, create the PDF files on your computer and upload them in the settings page.

<!--
إذا لم يكن على الخادم متصفح، فأنشئ ملفات السيرة على جهازك وارفعها من صفحة الإعدادات
-->
