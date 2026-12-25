<?php

// Texts of the admin panel in Turkish: menu, names of the fields, examples and hints.
// The other languages have the same keys, and a test checks it.
// نصوص لوحة التحكم بالتركية: القائمة وأسماء الخانات والأمثلة والشروحات
// اللغات الأخرى فيها المفاتيح نفسها، ويتأكد من ذلك اختبار

return [
    'nav' => [
        'content' => 'Özgeçmiş içeriği',
        'administration' => 'Yönetim',
        'view_site' => 'Siteyi görüntüle',
    ],

    'first_admin' => [
        'title' => 'Henüz yönetici hesabı yok',
        'text' => 'Proje klasöründe bir terminalden hesabınızı oluşturun, ardından buradan giriş yapın:',
    ],

    'dashboard' => [
        'new_messages' => 'Yeni mesajlar',
        'projects' => 'Görünen projeler',
        'certificates' => 'Görünen sertifikalar',
        'cv' => 'CV dosyası',
        'cv_ready' => 'Güncel',
        'cv_outdated' => 'Güncellenmeli',
        'cv_missing' => 'Henüz oluşturulmadı',
        'latest_messages' => 'Son mesajlar',
        'no_messages' => 'Henüz mesaj yok',
    ],

    'resources' => [
        'message' => ['singular' => 'Mesaj', 'plural' => 'Mesajlar'],
        'project' => ['singular' => 'Proje', 'plural' => 'Projeler'],
        'experience' => ['singular' => 'Deneyim', 'plural' => 'Mesleki deneyim'],
        'education' => ['singular' => 'Diploma', 'plural' => 'Eğitim'],
        'certificate' => ['singular' => 'Sertifika', 'plural' => 'Sertifikalar ve kurslar'],
        'technology' => ['singular' => 'Teknoloji', 'plural' => 'Teknolojiler'],
        'skill' => ['singular' => 'Yetkinlik', 'plural' => 'Yetkinlik seviyeleri'],
        'spoken_language' => ['singular' => 'Dil', 'plural' => 'Diller'],
    ],

    // The line under the title of each page.
    // السطر الذي تحت عنوان كل صفحة
    'descriptions' => [
        'message' => 'İletişim formundan gelen mesajlar. Her mesaj için size e-posta gelir. Mesajın sayfasından e-posta ya da WhatsApp ile yanıtlayabilir, durumunu değiştirebilirsiniz.',
        'project' => 'Sitedeki ve PDF’teki çalışmalarınız, her cihaz için görsellerle. Öne çıkanlar büyük görsellerle önce, diğerleri ek projelerde görünür. Sürükleyerek sıralayın.',
        'experience' => 'Çalıştığınız yerler. Hâlâ çalışıyorsanız bitiş yılını boş bırakın.',
        'education' => 'Diplomalarınız, ayrıntıları ve üniversite logosu.',
        'certificate' => 'Kurslar ve mesleki sertifikalar. Dosya eklerseniz sitede bağlantısı görünür.',
        'technology' => 'Kullandığınız diller, çatılar ve araçlar; her birinin bir simgesi vardır.',
        'skill' => 'Alanlarınız ve yetkinlik yüzdesi. Çubuk görünmesin istiyorsanız yüzdeyi boş bırakın.',
        'spoken_language' => 'Konuştuğunuz diller ve seviyeniz.',
    ],

    'message_status' => [
        'new' => 'Yeni',
        'read' => 'Okundu',
        'replied' => 'Yanıtlandı',
        'archived' => 'Arşivlendi',
    ],

    'sections' => [
        'sender' => 'Gönderen',
        'message' => 'Mesaj',
        'links' => 'Bağlantılar',
        'pictures' => 'Proje görselleri',
        'publishing' => 'Yayın',
    ],

    'actions' => [
        'reply_email' => 'E-postayla yanıtla',
        'reply_whatsapp' => 'WhatsApp’tan yanıtla',
        'change_status' => 'Durumu değiştir',
        'preview' => 'Sitede göster',
    ],

    // Names of the fields. The panel finds each one by the name of its column.
    // أسماء الخانات، وتجد اللوحة كل اسم حسب اسم العمود
    'fields' => [
        'title' => 'Başlık',
        'name' => 'Ad',
        'description' => 'Açıklama',
        'tags' => 'Kullanılan teknolojiler',
        'source_label' => 'Kod bağlantısının metni',
        'note' => 'Kısa not',
        'live_url' => 'Canlı sitenin adresi',
        'source_url' => 'Kodun adresi',
        'cover_image' => 'Ana görsel',
        'preview' => 'Görsel',
        'is_featured' => 'Öne çıkan',
        'is_visible' => 'Sitede görünür',
        'role' => 'Görev',
        'company' => 'Şirket',
        'period' => 'Dönem',
        'start_year' => 'Başlangıç yılı',
        'end_year' => 'Bitiş yılı',
        'degree' => 'Diploma',
        'institution' => 'Üniversite',
        'location' => 'Şehir',
        'details' => 'Ayrıntılar',
        'logo' => 'Logo',
        'issuer' => 'Veren kurum',
        'year' => 'Yıl',
        'file' => 'Sertifika dosyası',
        'icon' => 'Simge',
        'level' => 'Yetkinlik',
        'language_level' => 'Seviye',
        'email' => 'E-posta',
        'phone' => 'Telefon',
        'locale' => 'Gönderenin dili',
        'body' => 'Mesaj',
        'status' => 'Durum',
        'created_at' => 'Gönderilme zamanı',
    ],

    // Pale examples inside empty fields.
    // أمثلة باهتة داخل الخانات الفارغة
    'placeholders' => [
        'project_title' => 'ör. E-Ticaret Mağazası Yönetim Sistemi',
        'tags' => 'Teknolojiyi yazıp Enter’a basın',
        'source_label' => 'ör. GitHub’da kodu incele',
        'note' => 'ör. Özel kod',
        'role' => 'ör. Laravel geliştiricisi',
        'company' => 'ör. Future Builders',
        'degree' => 'ör. Bilgisayar Mühendisliği (Lisans)',
        'institution' => 'ör. Kütahya Dumlupınar Üniversitesi',
        'location' => 'ör. Kütahya, Türkiye',
        'certificate' => 'ör. Microsoft Excel',
        'issuer' => 'ör. Udemy',
        'certificate_year' => 'ör. 2022',
        'icon' => 'Bir simge seçin',
        'skill' => 'ör. Veri Tabanları (MySQL / MongoDB)',
        'language' => 'ör. Türkçe',
        'language_level' => 'ör. Orta üstü (B2)',
        'start_year' => 'ör. 2018',
        'end_year' => 'Devam ediyorsa boş bırakın',
        'image' => 'Görseli buraya bırakın ya da <span class="filepond--label-action">göz atın</span>',
    ],

    // Small hints under the fields.
    // شروحات صغيرة تحت الخانات
    'help' => [
        'pictures' => 'Hepsi isteğe bağlı. Ekran görüntülerini alındıkları cihazın alanına yükleyin. Sitede o cihazın çerçevesinde görünür, bir düğmeyle cihazlar arasında geçilir. 10 MB’a kadar JPG, PNG ya da WebP; otomatik olarak üç boyutta WebP’ye dönüştürülür.',
        'cover_image' => 'Projeyi tek başına anlatan görsel. İlk sırada ve olduğu gibi, cihaz çerçevesi olmadan görünür.',
        'is_featured' => '"Öne Çıkan Projeler" bölümünde büyük görselle görünür.',
        'start_year' => 'Yalnızca mezuniyet yılının görünmesi için boş bırakın.',
        'skill_level' => '1 ile 100 arası. Çubuk görünmesin istiyorsanız boş bırakın.',
        'certificate_file' => '5 MB’a kadar PDF ya da görsel. Dosyayı herkes açabilir ve içindeki her şeyi görebilir.',
    ],

    'settings' => [
        'title' => 'Site ayarları',
        'save' => 'Ayarları kaydet',
        'saved' => 'Ayarlar kaydedildi',
        'tabs' => [
            'identity' => 'Kimlik',
            'contact' => 'İletişim',
            'cv' => 'CV dosyası',
            'appearance' => 'Görünüm',
            'seo' => 'SEO',
        ],
        'fields' => [
            'name' => 'Ad',
            'headline' => 'Mesleki unvan',
            'intro' => 'Tanıtım cümlesi',
            'about' => 'Hakkımda',
            'location' => 'Şehir',
            'photo' => 'Portre',
            'favicon' => 'Tarayıcı simgesi',
            'email' => 'E-posta',
            'phone' => 'Telefon',
            'whatsapp' => 'WhatsApp',
            'social_links' => 'GitHub ve sosyal ağlar',
            'github_username' => 'GitHub kullanıcı adı',
            'cv_files' => 'İndirilebilir PDF dosyaları',
            'brand' => 'Sitenin üstündeki kısa ad',
            'primary_color' => 'Ana renk',
            'ink_color' => 'Koyu renk',
            'paper_color' => 'Açık renk',
            'seo_title' => 'Arama motoru başlığı',
            'seo_description' => 'Arama motoru açıklaması',
            'og_image' => 'Paylaşım görseli',
        ],
        'placeholders' => [
            'seo_title' => 'Boş bırakırsanız ad ve mesleki unvan kullanılır',
            'seo_description' => 'Google’da başlığın altında görünen satır, en fazla 160 karakter',
        ],
        'help' => [
            'photo' => 'Net, dikey bir fotoğraf. Otomatik olarak üç boyutta WebP’ye dönüştürülür.',
            'favicon' => '512 KB’a kadar kare PNG, SVG ya da ICO.',
            'email' => 'Sitede görünür; iletişim formundaki mesajlar da bu adrese gelir.',
            'whatsapp' => 'Uluslararası biçimde, ör. 905xxxxxxxxx',
            'github_username' => 'Hesabınızın bağlantısı ve kodlama aktivitesi bölümü bununla oluşturulur.',
            'cv_files' => 'Tek düğme, sitenin şu anki içeriğinden her dilde bir PDF oluşturur. İsterseniz kendi dosyanızı da yükleyebilirsiniz.',
            'cv_files_outdated' => 'Bu dosyalar oluşturulduktan sonra içerik değişti. Siteyle aynı olmaları için "PDF dosyalarını güncelle" düğmesine basın.',
            'cv_files_upload_only' => 'Her dil için bir PDF yükleyin. Otomatik oluşturma için sitenin çalıştığı makinede Chrome ya da Edge gerekir.',
            'primary_color' => 'Düğmeler ve bağlantılar',
            'ink_color' => 'Açık modda metin, koyu modda ve sayfanın üstünde arka plan',
            'paper_color' => 'Açık modda arka plan, koyu modda metin',
            'og_image' => 'Site bağlantısı paylaşıldığında görünür. En uygun boyut 1200×630',
        ],
        'low_contrast' => 'Açık renk koyu renge çok yakın, metin okunmaz. Birbirinden daha uzak iki renk seçin.',
        'generate_cv' => 'PDF dosyalarını güncelle',
        'generate_cv_confirm' => 'Kaydedilmiş içerikten her dilde yeni bir dosya oluşturur ve mevcut dosyaların yerine koyar. Birkaç saniye sürer. Önce bu sayfadaki değişikliklerinizi kaydedin.',
        'generate_cv_done' => 'PDF dosyaları artık siteyle aynı',
        'generate_cv_failed' => 'PDF dosyaları oluşturulamadı, önceki dosyalar olduğu gibi duruyor. Ayrıntılar storage/logs klasöründe.',
    ],

    'backup' => [
        'title' => 'Yedekleme',
        'heading' => 'Veritabanı kopyası',
        'description' => 'Sitedeki tüm yazılı içerik tek dosyada: özgeçmiş, projeler, ayarlar, mesajlar ve hesaplar.',
        'notes' => [
            'Her büyük değişiklikten önce bir kopya indirin.',
            'Dosyada size yazan kişilerin bilgileri vardır. Özel bir yerde saklayın ve GitHub’a yüklemeyin.',
            'Yüklenen görseller ve dosyalar bu kopyada yoktur. Onlar storage/app/public klasöründedir.',
        ],
        'download' => 'Şimdi kopya indir',
    ],
];
