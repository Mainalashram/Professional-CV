<?php

// The first content of the site. After seeding, everything here is edited in the admin panel.
// The Arabic text is the original: English and Turkish say the same, sentence by sentence.
// المحتوى الأول للموقع، وبعد التعبئة يُعدَّل كل شيء من لوحة التحكم
// النص العربي هو الأصل، والإنجليزي والتركي يقولان الشيء نفسه جملة بجملة

return [
    // The site and its owner. The pictures and files named here are in database/seeders/assets.
    // الموقع وصاحبه، والصور والملفات المذكورة هنا موجودة في مجلد ملفات التعبئة
    'settings' => [
        'name' => ['ar' => 'معن الأشرم', 'en' => 'Main Alashram', 'tr' => 'Main Alashram'],
        'headline' => [
            'ar' => 'مهندس حاسوب ومطور تطبيقات متكاملة (Laravel Specialist)',
            'en' => 'Computer Engineer & Full-Stack Developer (Laravel Specialist)',
            'tr' => 'Bilgisayar Mühendisi ve Full-Stack Geliştirici (Laravel Uzmanı)',
        ],
        'intro' => [
            'ar' => 'شغوف ببناء تطبيقات ويب عالية الأداء، ومتخصص في منظومة Laravel وتصميم قواعد البيانات المعقدة وبناء RESTful APIs متكاملة.',
            'en' => 'Passionate about building high-performance web applications, and specialized in the Laravel ecosystem, designing complex databases and building integrated RESTful APIs.',
            'tr' => 'Yüksek performanslı web uygulamaları geliştirmeye tutkuyla bağlıyım; Laravel ekosistemi, karmaşık veri tabanları tasarlama ve entegre RESTful API’ler geliştirme konularında uzmanım.',
        ],
        'about' => [
            'ar' => '<p><strong>مطور ويب بخلفية هندسية صلبة</strong>، أجمع بين مهارات الإدارة بصفتي رائد أعمال (مؤسس منصة خدمات طلابية منذ 2017) والمهارات التقنية العميقة. أمتلك خبرة في بناء الأنظمة المخصصة، من المنصات التعليمية الضخمة إلى متاجر التجارة الإلكترونية.</p>'
                .'<p>لا يقتصر عملي على كتابة الكود، بل يمتد ليشمل <strong>معمارية البرمجيات (Software Architecture)</strong>، وتحسين الظهور في محركات البحث (<strong>SEO</strong>)، وضمان أفضل تجربة مستخدم (<strong>UX</strong>). أسعى دائمًا إلى تحويل التحديات التقنية إلى حلول بسيطة وفعّالة وقابلة للتوسع باستخدام الكود النظيف (Clean Code).</p>',
            'en' => '<p><strong>Web developer with a solid engineering background</strong>, combining management skills as an entrepreneur (founder of a student services platform since 2017) with deep technical skills. I have experience in building custom systems, from large educational platforms to e-commerce stores.</p>'
                .'<p>My work is not limited to writing code. It extends to <strong>software architecture</strong>, improving visibility in search engines (<strong>SEO</strong>) and ensuring the best user experience (<strong>UX</strong>). I always aim to turn technical challenges into simple, effective and scalable solutions using clean code.</p>',
            'tr' => '<p><strong>Güçlü bir mühendislik geçmişine sahip web geliştirici</strong> olarak, girişimci kimliğimle edindiğim yönetim becerilerini (2017’den beri bir öğrenci hizmetleri platformunun kurucusuyum) derin teknik becerilerle birleştiriyorum. Büyük eğitim platformlarından e-ticaret mağazalarına kadar özel sistemler geliştirme konusunda deneyim sahibiyim.</p>'
                .'<p>Çalışmalarım kod yazmakla sınırlı değil; <strong>yazılım mimarisini (Software Architecture)</strong>, arama motorlarında görünürlüğü artırmayı (<strong>SEO</strong>) ve en iyi kullanıcı deneyimini (<strong>UX</strong>) sağlamayı da kapsıyor. Teknik zorlukları her zaman temiz kod (Clean Code) ile basit, etkili ve ölçeklenebilir çözümlere dönüştürmeyi hedefliyorum.</p>',
        ],
        'location' => ['ar' => 'إسطنبول، تركيا', 'en' => 'Istanbul, Turkey', 'tr' => 'İstanbul, Türkiye'],
        'brand' => 'Main.Dev',
        'photo' => 'portrait.webp',
        'favicon' => 'favicon.svg',
        'og_image' => 'share.jpg',
        'email' => 'main.alashram@gmail.com',
        'phone' => '+90 539 232 66 30',
        'whatsapp' => '905392326630',
        'github_username' => 'MainAlashram',
    ],

    // Projects, in the order of the site. is_featured separates the main ones from the additional ones.
    // المشاريع بترتيب ظهورها، وخانة التمييز تفصل الأساسية عن الإضافية
    'projects' => [
        [
            'title' => [
                'ar' => 'موقع بناة المستقبل (النسخة النهائية V3)',
                'en' => 'Future Builders Website (Final Version V3)',
                'tr' => 'Future Builders Web Sitesi (Nihai Sürüm V3)',
            ],
            'description' => [
                'ar' => '<p>مشروع تجاري متكامل يمثل النسخة الثالثة والنهائية من المنصة. ركّزت فيها على <strong>التسويق الرقمي (SEO)</strong> وتحسين <strong>تجربة المستخدم (UX)</strong>، مما أدى إلى تصدّر نتائج البحث عن خدمات الطلاب في تركيا.</p>'
                    .'<ul>'
                    .'<li>لوحة تحكم مبنية خصيصًا للمنصة: صلاحيات لكل موظف، وسجل نشاط يحفظ القيم قبل التعديل وبعده، ودخول بخطوتين.</li>'
                    .'<li>معاينة الصفحات قبل حفظها، واستيراد التخصصات والرسوم من CSV، وفحص الروابط المعطلة.</li>'
                    .'<li>بحث بالعربية والتركية والإنجليزية، وصفحة رسوم لكل تخصص باللغات الثلاث مع Schema و&nbsp;hreflang.</li>'
                    .'<li>نتيجة Lighthouse للصفحة الرئيسية على الهاتف: 99 للأداء، و&nbsp;100 لإمكانية الوصول وأفضل الممارسات و&nbsp;SEO (ديسمبر 2026).</li>'
                    .'</ul>',
                'en' => '<p>A comprehensive commercial project representing the third and final version of the platform. In it I focused on <strong>digital marketing (SEO)</strong> and improving the <strong>user experience (UX)</strong>, which led to top rankings in the search results for student services in Turkey.</p>'
                    .'<ul>'
                    .'<li>An admin panel built specifically for the platform: permissions for each staff member, an activity log that keeps the values before and after every change, and two-step sign-in.</li>'
                    .'<li>Page previews before saving, import of majors and fees from CSV, and a check for broken links.</li>'
                    .'<li>Search in Arabic, Turkish and English, and a fees page for each major in all three languages with Schema and hreflang.</li>'
                    .'<li>Lighthouse score for the home page on mobile: 99 for performance, and 100 for accessibility, best practices and SEO (December 2026).</li>'
                    .'</ul>',
                'tr' => '<p>Platformun üçüncü ve nihai sürümünü temsil eden kapsamlı bir ticari proje. Bu sürümde <strong>dijital pazarlamaya (SEO)</strong> ve <strong>kullanıcı deneyimini (UX)</strong> geliştirmeye odaklandım; bu sayede platform, Türkiye’deki öğrenci hizmetleri aramalarında ilk sıralara yükseldi.</p>'
                    .'<ul>'
                    .'<li>Platforma özel geliştirilmiş yönetim paneli: her çalışan için yetkiler, değişiklikten önceki ve sonraki değerleri saklayan etkinlik kaydı ve iki adımlı giriş.</li>'
                    .'<li>Kaydetmeden önce sayfa önizlemesi, bölüm ve ücretlerin CSV’den aktarımı ve bozuk bağlantı denetimi.</li>'
                    .'<li>Arapça, Türkçe ve İngilizce arama; her bölüm için üç dilde, Schema ve hreflang içeren ücret sayfası.</li>'
                    .'<li>Ana sayfanın mobil Lighthouse sonucu: performans 99; erişilebilirlik, en iyi uygulamalar ve SEO 100 (Aralık 2026).</li>'
                    .'</ul>',
            ],
            'tags' => [
                'ar' => ['Laravel', 'MySQL', 'JavaScript', 'SEO', 'UI/UX Design'],
                'en' => ['Laravel', 'MySQL', 'JavaScript', 'SEO', 'UI/UX Design'],
                'tr' => ['Laravel', 'MySQL', 'JavaScript', 'SEO', 'UI/UX Design'],
            ],
            // Pictures of each device. cover_image is one picture for the whole project.
            // صور كل جهاز، أما صورة الغلاف فهي واحدة للمشروع كله
            'images' => [
                'desktop' => ['futurebuilders-v3-desktop-1.webp', 'futurebuilders-v3-desktop-2.webp'],
                'tablet' => ['futurebuilders-v3-tablet-1.webp', 'futurebuilders-v3-tablet-2.webp'],
                'mobile' => ['futurebuilders-v3-mobile-1.webp', 'futurebuilders-v3-mobile-2.webp'],
            ],
            'live_url' => 'https://futurebuilders.com.tr',
            'note' => ['ar' => 'كود خاص', 'en' => 'Private code', 'tr' => 'Özel kod'],
            'is_featured' => true,
        ],
        [
            'title' => [
                'ar' => 'متجر أتاكيت للتجارة الإلكترونية',
                'en' => 'Ataket E-Commerce Store',
                'tr' => 'Ataket E-Ticaret Mağazası',
            ],
            'description' => [
                'ar' => '<p>نظام تجارة إلكترونية متكامل مبني بـ <strong>PHP</strong> و&nbsp;<strong>MySQL</strong>. يتميز بإدارة السلة، ومعالجة الطلبات، ونظام آمن لحسابات المستخدمين (bcrypt)، مع صفحات يتابع فيها الزبون طلباته ويعدّل بياناته.</p>',
                'en' => '<p>A comprehensive e-commerce system built with <strong>PHP</strong> and <strong>MySQL</strong>. It features cart management, order processing and a secure user account system (bcrypt), with pages where customers follow their orders and edit their details.</p>',
                'tr' => '<p><strong>PHP</strong> ve <strong>MySQL</strong> ile geliştirilmiş kapsamlı bir e-ticaret sistemi. Sepet yönetimi, sipariş işleme ve güvenli bir kullanıcı hesabı sistemiyle (bcrypt) öne çıkar; müşterilerin siparişlerini takip edip bilgilerini düzenlediği sayfalar da içerir.</p>',
            ],
            'tags' => [
                'ar' => ['PHP', 'MySQL', 'JavaScript', 'Bootstrap'],
                'en' => ['PHP', 'MySQL', 'JavaScript', 'Bootstrap'],
                'tr' => ['PHP', 'MySQL', 'JavaScript', 'Bootstrap'],
            ],
            'cover_image' => 'ataket.webp',
            'images' => [
                'desktop' => ['ataket-desktop-1.webp', 'ataket-desktop-2.webp'],
                'mobile' => ['ataket-mobile-1.webp', 'ataket-mobile-2.webp'],
            ],
            'source_url' => 'https://github.com/MainAlashram/E-CommerceSystem',
            'source_label' => [
                'ar' => 'مراجعة بنية قاعدة البيانات (Database Schema)',
                'en' => 'Review the database schema',
                'tr' => 'Veri tabanı şemasını incele',
            ],
            'is_featured' => true,
        ],
        [
            'title' => [
                'ar' => 'منصة تعليمية (النسخة المطوّرة V2)',
                'en' => 'Educational Platform (Enhanced Version V2)',
                'tr' => 'Eğitim Platformu (Geliştirilmiş Sürüm V2)',
            ],
            'description' => [
                'ar' => '<p>بدأ المشروع على شكل نظام مصادقة باستخدام <strong>MERN Stack</strong>، ثم طوّرته بالكامل (V2) إلى منصة متكاملة لخدمات الطلاب باستخدام <strong>Laravel</strong>، لتعزيز المعمارية البرمجية وأداء قواعد البيانات.</p>',
                'en' => '<p>The project started as an authentication system built with the <strong>MERN Stack</strong>. I then fully developed it (V2) into a comprehensive student services platform with <strong>Laravel</strong>, to strengthen the software architecture and database performance.</p>',
                'tr' => '<p>Proje, <strong>MERN Stack</strong> ile geliştirilen bir kimlik doğrulama sistemi olarak başladı. Ardından yazılım mimarisini ve veri tabanı performansını güçlendirmek için <strong>Laravel</strong> ile baştan sona geliştirerek (V2) kapsamlı bir öğrenci hizmetleri platformuna dönüştürdüm.</p>',
            ],
            'tags' => [
                'ar' => ['Laravel', 'React', 'Node.js', 'Express', 'MongoDB'],
                'en' => ['Laravel', 'React', 'Node.js', 'Express', 'MongoDB'],
                'tr' => ['Laravel', 'React', 'Node.js', 'Express', 'MongoDB'],
            ],
            'images' => [
                'desktop' => ['futurebuilders-v2-desktop-1.webp', 'futurebuilders-v2-desktop-2.webp', 'futurebuilders-v2-desktop-3.webp'],
                'tablet' => ['futurebuilders-v2-tablet-1.webp', 'futurebuilders-v2-tablet-2.webp'],
                'mobile' => ['futurebuilders-v2-mobile-1.webp', 'futurebuilders-v2-mobile-2.webp'],
            ],
            'source_url' => 'https://github.com/MainAlashram/FutureBuilders-University-Portal',
            'source_label' => [
                'ar' => 'استعراض تطوّر المشروع على GitHub',
                'en' => 'View the project’s evolution on GitHub',
                'tr' => 'Projenin gelişimini GitHub’da incele',
            ],
            'is_featured' => true,
        ],
        [
            'title' => [
                'ar' => 'نظام إدارة متجر إلكتروني (Laravel)',
                'en' => 'E-Commerce Store Management System (Laravel)',
                'tr' => 'E-Ticaret Mağazası Yönetim Sistemi (Laravel)',
            ],
            'description' => [
                'ar' => '<p>لوحة تحكم (Full-Stack) لإدارة المتاجر باستخدام <strong>Laravel&nbsp;8</strong>، بنيتها على مشروع <strong>Laravel-AdminLTE</strong> المنشور على GitHub. أضفت إليها التصنيفات والمنتجات والمقالات مع صورها، وربطتها بنظام صلاحياته (RBAC)، مع واجهة مستخدم متجاوبة تمامًا.</p>',
                'en' => '<p>A full-stack admin panel for managing stores with <strong>Laravel&nbsp;8</strong>, built on the <strong>Laravel-AdminLTE</strong> project published on GitHub. I added categories, products and posts with their images, and connected them to its permissions system (RBAC), with a fully responsive user interface.</p>',
                'tr' => '<p>Mağaza yönetimi için <strong>Laravel&nbsp;8</strong> ile, GitHub’da yayımlanmış <strong>Laravel-AdminLTE</strong> projesi üzerine kurduğum full-stack bir yönetim paneli. Kategorileri, ürünleri ve yazıları görselleriyle birlikte ekleyip projenin yetki sistemine (RBAC) bağladım; kullanıcı arayüzü tam duyarlıdır (responsive).</p>',
            ],
            'tags' => [
                'ar' => ['Laravel 8', 'PHP', 'MySQL', 'AdminLTE', 'Bootstrap'],
                'en' => ['Laravel 8', 'PHP', 'MySQL', 'AdminLTE', 'Bootstrap'],
                'tr' => ['Laravel 8', 'PHP', 'MySQL', 'AdminLTE', 'Bootstrap'],
            ],
            'images' => [
                'desktop' => ['dpu-shop-desktop-1.webp', 'dpu-shop-desktop-2.webp'],
                'tablet' => ['dpu-shop-tablet-1.webp', 'dpu-shop-tablet-2.webp'],
                'mobile' => ['dpu-shop-mobile-1.webp', 'dpu-shop-mobile-2.webp'],
            ],
            'source_url' => 'https://github.com/MainAlashram/dpu-shop-management',
            'source_label' => [
                'ar' => 'معاينة إدارة المنتجات وربطها بالصلاحيات (RBAC)',
                'en' => 'View the product management and its permissions (RBAC)',
                'tr' => 'Ürün yönetimini ve yetkilerini (RBAC) incele',
            ],
            'is_featured' => true,
        ],
        [
            'title' => [
                'ar' => 'تحدي الذاكرة (C# Memory Match Pro)',
                'en' => 'Memory Challenge (C# Memory Match Pro)',
                'tr' => 'Hafıza Mücadelesi (C# Memory Match Pro)',
            ],
            'description' => [
                'ar' => '<p>تطبيق تفاعلي يعتمد على <strong>البرمجة الكائنية (OOP)</strong>. يختبر سرعة البديهة والذاكرة، مع التركيز على <strong>خوارزميات إدارة الحالة</strong> وتصميم واجهة مستخدم سلسة باستخدام WinForms.</p>',
                'en' => '<p>An interactive application based on <strong>object-oriented programming (OOP)</strong>. It tests quick thinking and memory, with a focus on <strong>state management algorithms</strong> and designing a smooth user interface with WinForms.</p>',
                'tr' => '<p><strong>Nesne yönelimli programlamaya (OOP)</strong> dayanan etkileşimli bir uygulama. Çabuk düşünmeyi ve hafızayı test eder; <strong>durum yönetimi algoritmalarına</strong> ve WinForms ile akıcı bir kullanıcı arayüzü tasarlamaya odaklanır.</p>',
            ],
            'tags' => [
                'ar' => ['C#', '.NET Framework', 'WinForms', 'OOP Principles'],
                'en' => ['C#', '.NET Framework', 'WinForms', 'OOP Principles'],
                'tr' => ['C#', '.NET Framework', 'WinForms', 'OOP Principles'],
            ],
            'cover_image' => 'memory-match.webp',
            'source_url' => 'https://github.com/MainAlashram/Memory-Match-Pro',
            'source_label' => [
                'ar' => 'معاينة خوارزمية إدارة الحالة ومنطق OOP',
                'en' => 'View the state management algorithm and OOP logic',
                'tr' => 'Durum yönetimi algoritmasını ve OOP mantığını incele',
            ],
            'is_featured' => true,
        ],
        [
            'title' => [
                'ar' => 'المساعد الصوتي الذكي (Python)',
                'en' => 'Smart Voice Assistant (Python)',
                'tr' => 'Akıllı Sesli Asistan (Python)',
            ],
            'description' => [
                'ar' => '<p>مساعد صوتي يعتمد على التعرف على الكلام: يحوّل الكلام الإنجليزي إلى نص، ويقارنه بأوامر محددة، ثم يجيب بالصوت أو يفتح المتصفح.</p><p>ملاحظة: يجب تشغيل مكبرات الصوت في اللابتوب.</p>',
                'en' => '<p>A voice assistant based on speech recognition: it turns spoken English into text, compares it with a fixed set of commands, then answers aloud or opens the browser.</p><p>Note: the laptop speakers must be on.</p>',
                'tr' => '<p>Konuşma tanımaya dayanan bir sesli asistan: İngilizce konuşmayı metne çevirir, belirli komutlarla karşılaştırır, ardından sesli yanıt verir veya tarayıcıyı açar.</p><p>Not: Dizüstü bilgisayarın hoparlörleri açık olmalıdır.</p>',
            ],
            'tags' => [
                'ar' => ['Python', 'SpeechRecognition', 'pyttsx3'],
                'en' => ['Python', 'SpeechRecognition', 'pyttsx3'],
                'tr' => ['Python', 'SpeechRecognition', 'pyttsx3'],
            ],
            'source_url' => 'https://github.com/MainAlashram/Voice-Controlled-AI-Assistant',
            'source_label' => [
                'ar' => 'فحص منطق التعرف على الأوامر الصوتية',
                'en' => 'Examine the voice command recognition logic',
                'tr' => 'Sesli komut tanıma mantığını incele',
            ],
            'is_featured' => false,
        ],
        [
            'title' => [
                'ar' => 'موقع بناة المستقبل (النسخة القديمة V1)',
                'en' => 'Future Builders Website (Old Version V1)',
                'tr' => 'Future Builders Web Sitesi (Eski Sürüm V1)',
            ],
            'description' => [
                'ar' => '<p>النسخة التأسيسية للمنصة، بنيتها بين نهاية 2019 وبداية 2020 باستخدام تقنيات MERN Stack للتحقق من المفاهيم الأولية لإدارة المستخدمين.</p>',
                'en' => '<p>The founding version of the platform. I built it between late 2019 and early 2020 with MERN Stack technologies to validate the initial concepts of user management.</p>',
                'tr' => '<p>Platformun temelini oluşturan sürüm. 2019 sonu ile 2020 başı arasında, kullanıcı yönetiminin ilk kavramlarını doğrulamak için MERN Stack teknolojileriyle geliştirdim.</p>',
            ],
            'tags' => ['ar' => ['MERN Stack'], 'en' => ['MERN Stack'], 'tr' => ['MERN Stack']],
            'cover_image' => 'futurebuilders-v1.webp',
            'images' => [
                'desktop' => ['futurebuilders-v1-desktop-1.webp', 'futurebuilders-v1-desktop-2.webp', 'futurebuilders-v1-desktop-3.webp'],
                'mobile' => ['futurebuilders-v1-mobile-1.webp', 'futurebuilders-v1-mobile-2.webp', 'futurebuilders-v1-mobile-3.webp'],
            ],
            'source_url' => 'https://github.com/MainAlashram/mern-educational-auth',
            'source_label' => [
                'ar' => 'معاينة نظام الدخول بعد إعادة بنائه (bcrypt وJWT)',
                'en' => 'View the rebuilt login system (bcrypt and JWT)',
                'tr' => 'Yeniden yazılan giriş sistemini incele (bcrypt ve JWT)',
            ],
            'note' => ['ar' => 'جزء من تطور المشروع', 'en' => 'Part of the project’s evolution', 'tr' => 'Projenin gelişim sürecinin bir parçası'],
            'is_featured' => false,
        ],
    ],

    // Jobs. Without an end_year a job is still going on.
    // الوظائف، وبدون سنة نهاية تكون الوظيفة مستمرة
    'experiences' => [
        [
            'role' => ['ar' => 'المؤسس والمدير التنفيذي', 'en' => 'Founder & CEO', 'tr' => 'Kurucu ve Genel Müdür (CEO)'],
            'company' => ['ar' => 'شركة بناة المستقبل', 'en' => 'Future Builders', 'tr' => 'Future Builders'],
            'description' => [
                'ar' => '<p>أسّست المنصة وأديرها، وأنا المسؤول عن كل جوانب عملها، مع فريق يساندني في أوقات الضغط.</p>'
                    .'<ul>'
                    .'<li><strong>تطوير الموقع:</strong> بنيته بنفسي باستخدام Laravel، وأنا المسؤول عن تطويره وتحسين تجربة المستخدم فيه.</li>'
                    .'<li><strong>التصميم والمونتاج:</strong> أصمم المحتوى البصري وأنفّذ مونتاج الفيديو.</li>'
                    .'<li><strong>التسويق:</strong> أخطط للحملات التسويقية وأديرها.</li>'
                    .'<li><strong>الطلاب:</strong> أتواصل مباشرة مع الطلاب الدوليين.</li>'
                    .'</ul>',
                'en' => '<p>I founded the platform and run it. I am responsible for every part of its work, with a team that supports me at busy times.</p>'
                    .'<ul>'
                    .'<li><strong>Website development:</strong> I built it myself with Laravel, and I am responsible for developing it and improving its user experience.</li>'
                    .'<li><strong>Design and video editing:</strong> I design the visual content and edit the videos.</li>'
                    .'<li><strong>Marketing:</strong> I plan and run the marketing campaigns.</li>'
                    .'<li><strong>Students:</strong> I communicate directly with international students.</li>'
                    .'</ul>',
                'tr' => '<p>Platformu kurdum ve yönetiyorum. İşin her alanından ben sorumluyum; yoğun dönemlerde bana destek olan bir ekibim var.</p>'
                    .'<ul>'
                    .'<li><strong>Web sitesi geliştirme:</strong> Siteyi Laravel ile kendim kurdum; geliştirilmesinden ve kullanıcı deneyiminin iyileştirilmesinden ben sorumluyum.</li>'
                    .'<li><strong>Tasarım ve video kurgu:</strong> Görsel içerikleri tasarlıyor, videoların kurgusunu yapıyorum.</li>'
                    .'<li><strong>Pazarlama:</strong> Pazarlama kampanyalarını planlıyor ve yürütüyorum.</li>'
                    .'<li><strong>Öğrenciler:</strong> Uluslararası öğrencilerle doğrudan iletişim kuruyorum.</li>'
                    .'</ul>',
            ],
            'start_year' => 2017,
        ],
    ],

    // Degrees. An end_year alone is the year of graduation.
    // الشهادات الدراسية، وسنة النهاية وحدها هي سنة التخرج
    'education' => [
        [
            'degree' => [
                'ar' => 'بكالوريوس في هندسة الحاسوب',
                'en' => 'Bachelor’s Degree in Computer Engineering',
                'tr' => 'Bilgisayar Mühendisliği (Lisans)',
            ],
            'institution' => [
                'ar' => 'جامعة كوتاهيا دملوبينار (Kütahya Dumlupınar University)',
                'en' => 'Kütahya Dumlupınar University',
                'tr' => 'Kütahya Dumlupınar Üniversitesi',
            ],
            'location' => ['ar' => 'كوتاهيا، تركيا', 'en' => 'Kütahya, Turkey', 'tr' => 'Kütahya, Türkiye'],
            'details' => [
                'ar' => '<ul><li>تخصص معمّق في <strong>هندسة البرمجيات</strong> والخوارزميات وتصميم نظم قواعد البيانات.</li><li>مشروع تخرج متميز في بناء <strong>أنظمة الإدارة المتكاملة</strong> باستخدام تقنيات الويب الحديثة.</li><li>دراسة متقدمة في لغات البرمجة (C,&nbsp;Python,&nbsp;Java) والذكاء الاصطناعي.</li></ul>',
                'en' => '<ul><li>In-depth specialization in <strong>software engineering</strong>, algorithms and database system design.</li><li>A distinguished graduation project in building <strong>integrated management systems</strong> with modern web technologies.</li><li>Advanced study of programming languages (C, Python, Java) and artificial intelligence.</li></ul>',
                'tr' => '<ul><li><strong>Yazılım mühendisliği</strong>, algoritmalar ve veri tabanı sistemleri tasarımında derinlemesine uzmanlaşma.</li><li>Modern web teknolojileriyle <strong>entegre yönetim sistemleri</strong> geliştirme üzerine seçkin bir bitirme projesi.</li><li>Programlama dilleri (C, Python, Java) ve yapay zeka üzerine ileri düzey çalışmalar.</li></ul>',
            ],
            'logo' => 'dumlupinar-logo.webp',
            'end_year' => 2026,
        ],
        [
            'degree' => [
                'ar' => 'دبلوم متوسط في البرمجة المدعومة بالذكاء الاصطناعي',
                'en' => 'Associate Degree in Artificial Intelligence Powered Coding',
                'tr' => 'Yapay Zeka Destekli Kodlama (Ön Lisans)',
            ],
            'institution' => [
                'ar' => 'جامعة أناضولو، تعليم الجامعة الثانية',
                'en' => 'Anadolu University, Second University Programme',
                'tr' => 'Anadolu Üniversitesi, İkinci Üniversite',
            ],
            'location' => ['ar' => 'إسكي شهير، تركيا', 'en' => 'Eskişehir, Turkey', 'tr' => 'Eskişehir, Türkiye'],
            'logo' => 'anadolu-logo.webp',
            'start_year' => 2026,
        ],
    ],

    // Certificates and courses, each with the file that visitors can open.
    // الشهادات والدورات، ومع كل واحدة الملف الذي يفتحه الزائر
    'certificates' => [
        [
            'title' => ['ar' => 'Microsoft Excel', 'en' => 'Microsoft Excel', 'tr' => 'Microsoft Excel'],
            'issuer' => ['ar' => 'Udemy', 'en' => 'Udemy', 'tr' => 'Udemy'],
            'description' => [
                'ar' => 'إتقان المعادلات المتقدمة والجداول المحورية',
                'en' => 'Mastery of advanced formulas and pivot tables',
                'tr' => 'İleri düzey formüllerde ve pivot tablolarda uzmanlık',
            ],
            'year' => 2021,
            'file' => 'udemy-excel.pdf',
        ],
        [
            'title' => ['ar' => 'التسويق الإلكتروني', 'en' => 'E-Marketing', 'tr' => 'E-Pazarlama'],
            'issuer' => ['ar' => 'جامعة إسطنبول أريل', 'en' => 'Istanbul Arel University', 'tr' => 'İstanbul Arel Üniversitesi'],
            'description' => [
                'ar' => 'تعلّم استراتيجيات التسويق الرقمي وإدارة الحملات الإعلانية',
                'en' => 'Learning digital marketing strategies and advertising campaign management',
                'tr' => 'Dijital pazarlama stratejileri ve reklam kampanyası yönetimi eğitimi',
            ],
            'year' => 2024,
            'file' => 'e-pazarlama.pdf',
        ],
        [
            'title' => ['ar' => 'التصميم باستخدام Canva', 'en' => 'Design with Canva', 'tr' => 'Canva ile Tasarım'],
            'issuer' => ['ar' => 'Udemy', 'en' => 'Udemy', 'tr' => 'Udemy'],
            'description' => [
                'ar' => 'تصميم الهويات البصرية والمنشورات الإبداعية، وتنسيق المحتوى الرقمي',
                'en' => 'Designing visual identities and creative posts, and formatting digital content',
                'tr' => 'Görsel kimlik ve yaratıcı gönderi tasarımı, dijital içerik düzenleme',
            ],
            'year' => 2022,
            'file' => 'udemy-canva.pdf',
        ],
    ],

    // Technologies. The icon is the name of a file in resources/svg/brands.
    // التقنيات، ومع كل واحدة اسم ملف شعارها
    'technologies' => [
        ['name' => 'Laravel', 'icon' => 'laravel'],
        ['name' => 'PHP', 'icon' => 'php'],
        ['name' => 'MySQL', 'icon' => 'mysql'],
        ['name' => 'JavaScript', 'icon' => 'javascript'],
        ['name' => 'React', 'icon' => 'react'],
        ['name' => 'Node.js', 'icon' => 'nodedotjs'],
        ['name' => 'C', 'icon' => 'c'],
        ['name' => 'Python', 'icon' => 'python'],
        ['name' => 'Java', 'icon' => 'java'],
        ['name' => 'Git', 'icon' => 'git'],
        ['name' => 'Bootstrap', 'icon' => 'bootstrap'],
        ['name' => 'SEO', 'icon' => 'seo'],
    ],

    // Skills. The level is a percentage.
    // المهارات، والمستوى نسبة مئوية
    'skills' => [
        ['name' => ['ar' => 'Laravel و PHP (خبير Backend)', 'en' => 'Laravel & PHP (Backend Expert)', 'tr' => 'Laravel & PHP (Backend Uzmanı)'], 'level' => 100],
        ['name' => ['ar' => 'JavaScript و RESTful APIs', 'en' => 'JavaScript & RESTful APIs', 'tr' => 'JavaScript & RESTful API’ler'], 'level' => 85],
        ['name' => ['ar' => 'قواعد البيانات (MySQL / MongoDB)', 'en' => 'Databases (MySQL / MongoDB)', 'tr' => 'Veri Tabanları (MySQL / MongoDB)'], 'level' => 90],
        ['name' => ['ar' => 'SEO وتجربة المستخدم (UX)', 'en' => 'SEO & User Experience (UX)', 'tr' => 'SEO & Kullanıcı Deneyimi (UX)'], 'level' => 100],
        ['name' => ['ar' => 'تطوير Full-Stack (MERN)', 'en' => 'Full-Stack Development (MERN)', 'tr' => 'Full-Stack Geliştirme (MERN)'], 'level' => 75],
        ['name' => ['ar' => 'أساسيات البرمجة (C / Python / Java)', 'en' => 'Programming Fundamentals (C / Python / Java)', 'tr' => 'Programlama Temelleri (C / Python / Java)'], 'level' => 55],
    ],

    // Spoken languages and their level.
    // اللغات ومستوى كل لغة
    'languages' => [
        ['name' => ['ar' => 'العربية', 'en' => 'Arabic', 'tr' => 'Arapça'], 'level' => ['ar' => 'اللغة الأم', 'en' => 'Native language', 'tr' => 'Ana dili']],
        ['name' => ['ar' => 'التركية', 'en' => 'Turkish', 'tr' => 'Türkçe'], 'level' => ['ar' => 'فوق المتوسط (B2)', 'en' => 'Upper intermediate (B2)', 'tr' => 'Orta üstü (B2)']],
        ['name' => ['ar' => 'الإنجليزية', 'en' => 'English', 'tr' => 'İngilizce'], 'level' => ['ar' => 'كفاءة تقنية', 'en' => 'Technical proficiency', 'tr' => 'Teknik yeterlilik']],
    ],
];
