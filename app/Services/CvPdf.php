<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\SpokenLanguage;
use App\Models\Technology;
use Illuminate\Process\Pool;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * The CV as an A4 document, built from the same content as the site and printed to PDF by an installed Chrome or Edge.
 * A browser is used because PHP's PDF libraries do not shape Arabic text correctly.
 * السيرة كصفحات للطباعة، تُبنى من محتوى الموقع نفسه ويطبعها متصفح مثبّت على الجهاز
 * استُخدم المتصفح لأن المكتبات المعتادة لا تصل الحروف العربية بشكل صحيح
 */
class CvPdf
{
    private const DIRECTORY = 'cv';

    private const TIMEOUT = 60;

    /**
     * Where Chrome, Chromium and Edge are installed by default.
     * الأماكن المعتادة للمتصفحات في كل نظام تشغيل
     */
    private const BROWSERS = [
        'Windows' => [
            'C:\Program Files\Google\Chrome\Application\chrome.exe',
            'C:\Program Files (x86)\Google\Chrome\Application\chrome.exe',
            'C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe',
            'C:\Program Files\Microsoft\Edge\Application\msedge.exe',
        ],
        'Darwin' => [
            '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
            '/Applications/Microsoft Edge.app/Contents/MacOS/Microsoft Edge',
            '/Applications/Chromium.app/Contents/MacOS/Chromium',
        ],
        'Linux' => ['/usr/bin/google-chrome', '/usr/bin/chromium', '/usr/bin/chromium-browser', '/usr/bin/microsoft-edge'],
    ];

    /**
     * Whether this computer can create the files.
     * هل يستطيع هذا الجهاز إنشاء الملفات
     */
    public function isAvailable(): bool
    {
        return $this->browser() !== null && function_exists('proc_open');
    }

    /**
     * Whether the content changed after the files were created. Files uploaded by hand are never outdated.
     * هل تغيّر المحتوى بعد إنشاء الملفات، أما الملف المرفوع يدويًا فلا يُعتبر قديمًا أبدًا
     */
    public function isOutdated(): bool
    {
        foreach (SiteSetting::current()?->cv_files ?? [] as $locale => $path) {
            // The file name ends with a code of its content. Another code means that the content changed.
            // اسم الملف ينتهي برمز من محتواه، وإذا اختلف الرمز فقد تغيّر المحتوى
            if (preg_match('/-([0-9a-f]{12})\.pdf$/', (string) $path, $match) && $match[1] !== $this->hash($this->html($locale))) {
                return true;
            }
        }

        return false;
    }

    /**
     * Creates the file of every language and links them to the site.
     * ينشئ ملفًا لكل لغة ويربطه بالموقع
     *
     * @return array<string, string> locale => path on the public disk
     */
    public function generate(): array
    {
        $settings = SiteSetting::query()->firstOrFail();
        $files = [];

        foreach ($this->print(array_map($this->html(...), $this->locales())) as $locale => [$html, $pdf]) {
            $files[$locale] = self::DIRECTORY.'/'.Str::beforeLast($this->fileName($locale), '.').'-'.$this->hash($html).'.pdf';
            SiteSetting::disk()->put($files[$locale], $pdf);
        }

        $settings->update(['cv_files' => $files]);

        return $files;
    }

    /**
     * The whole document in one file: styles, fonts and photo are embedded, so it opens and prints anywhere.
     * المستند كله في ملف واحد مع التنسيق والخطوط والصورة، فيُفتح ويُطبع في أي مكان
     */
    public function html(string $locale): string
    {
        $current = App::getLocale();
        App::setLocale($locale);

        try {
            $settings = SiteSetting::current() ?? new SiteSetting;
            [$featured, $additional] = Project::query()->listed()->get()->partition('is_featured');

            $html = view('cv.document', [
                'lang' => $locale,
                'dir' => config("app.locales.{$locale}.dir"),
                'settings' => $settings,
                'photo' => $this->photo($settings),
                'featured' => $featured,
                'additional' => $additional,
                'technologies' => Technology::query()->listed()->pluck('name'),
                'experiences' => Experience::query()->listed()->get(),
                'education' => Education::query()->listed()->get(),
                'certificates' => Certificate::query()->listed()->get(),
                'skills' => Skill::query()->listed()->get(),
                'languages' => SpokenLanguage::query()->listed()->get(),
                'styles' => $this->styles(),
            ])->render();

            // Inside the panel Livewire marks every condition with comments, which would make the same CV look changed.
            // لوحة التحكم تضيف تعليقات مخفية، فتُحذف حتى لا تبدو السيرة نفسها مختلفة
            return preg_replace('/<!--\[if (?:END)?BLOCK\]><!\[endif\]-->/', '', $html);
        } finally {
            App::setLocale($current);
        }
    }

    /**
     * What the visitor's file is called, such as Main-Alashram-CV-EN.pdf.
     * اسم الملف الذي يحمّله الزائر، وفيه الاسم واللغة
     */
    public function fileName(string $locale): string
    {
        // Latin letters survive every mail client and applicant system.
        // الحروف اللاتينية تعمل في كل برامج البريد وأنظمة التوظيف
        $name = Str::slug((string) SiteSetting::current()?->getTranslation('name', 'en'), '-', 'en');

        return implode('-', array_filter([Str::title($name), 'CV', strtoupper($locale)])).'.pdf';
    }

    /**
     * Prints every page at the same time, each in a browser of its own.
     * يطبع كل اللغات في الوقت نفسه، ولكل لغة متصفح خاص بها
     *
     * @param  array<string, string>  $pages  locale => HTML
     * @return array<string, array{string, string}> locale => [HTML, PDF]
     */
    private function print(array $pages): array
    {
        $browser = $this->browser() ?? throw new RuntimeException('Chrome or Edge was not found. Set CV_BROWSER in .env to its path.');
        $workspace = storage_path('framework/cv-'.Str::ulid());

        try {
            foreach ($pages as $locale => $html) {
                File::ensureDirectoryExists("{$workspace}/{$locale}");
                File::put("{$workspace}/{$locale}/cv.html", $html);
            }

            $results = Process::pool(function (Pool $pool) use ($browser, $workspace, $pages) {
                foreach (array_keys($pages) as $locale) {
                    $pool->as($locale)
                        ->timeout(self::TIMEOUT)
                        ->env(['TEMP' => $workspace, 'TMP' => $workspace])
                        ->command([
                            $browser,
                            '--headless=new', '--disable-gpu', '--disable-extensions', '--no-first-run', '--hide-scrollbars',
                            "--user-data-dir={$workspace}/{$locale}/profile",
                            '--no-pdf-header-footer',
                            "--print-to-pdf={$workspace}/{$locale}/cv.pdf",
                            self::fileUri("{$workspace}/{$locale}/cv.html"),
                        ]);
                }
            })->start()->wait();

            return collect($pages)->map(function (string $html, string $locale) use ($workspace, $results) {
                $file = "{$workspace}/{$locale}/cv.pdf";
                $pdf = File::exists($file) ? File::get($file) : '';

                if (! str_starts_with($pdf, '%PDF')) {
                    throw new RuntimeException("The browser did not create the {$locale} PDF: ".trim($results[$locale]->errorOutput()));
                }

                return [$html, $pdf];
            })->all();
        } finally {
            // On Windows the browser may hold a file for a moment after it has ended, and deleteDirectory() does not say so.
            // So the folder itself is checked, and tried again. If it stays after all, the log tells it and the files are kept.
            // على ويندوز قد يُبقي المتصفح ملفًا مفتوحًا للحظة بعد إغلاقه، وأمر الحذف لا يخبرنا بذلك
            // لذلك نتحقق من المجلد نفسه ونعيد المحاولة، وإن بقي يُكتب ذلك في السجل ولا تضيع الملفات
            rescue(fn () => retry(10, function () use ($workspace) {
                File::deleteDirectory($workspace);
                throw_if(File::exists($workspace), RuntimeException::class, "Could not delete {$workspace}");
            }, 300));
        }
    }

    /**
     * The browser named in .env, or the first one that is installed.
     * المتصفح المكتوب في ملف البيئة، أو أول متصفح مثبّت على الجهاز
     */
    private function browser(): ?string
    {
        if (filled($configured = config('services.cv.browser'))) {
            return is_file($configured) ? $configured : null;
        }

        return collect(self::BROWSERS[PHP_OS_FAMILY] ?? [])->first(fn (string $path) => is_file($path));
    }

    /**
     * The document's own stylesheet and the site's font, with the font files embedded.
     * تنسيق السيرة وخط الموقع، وملفات الخط موضوعة داخل الصفحة
     */
    private function styles(): string
    {
        $fonts = Vite::content('resources/css/fonts.css');
        $directory = dirname(public_path('build/'.$this->manifestFile('resources/css/fonts.css')));

        $fonts = preg_replace_callback('#url\(["\']?(?!data:)([^)"\']+\.woff2)["\']?\)#', function (array $match) use ($directory) {
            return 'url(data:font/woff2;base64,'.base64_encode(File::get($directory.'/'.basename($match[1]))).')';
        }, $fonts);

        return $fonts.File::get(resource_path('css/document.css'));
    }

    /**
     * npm run build gives files new names and writes them into this list.
     * أمر البناء يعطي الملفات أسماء جديدة ويكتبها في هذه القائمة
     */
    private function manifestFile(string $entry): string
    {
        return File::json(public_path('build/manifest.json'))[$entry]['file'];
    }

    private function photo(SiteSetting $settings): ?string
    {
        $path = "{$settings->photo}/thumb.webp";

        return filled($settings->photo) && SiteSetting::disk()->exists($path)
            ? 'data:image/webp;base64,'.base64_encode(SiteSetting::disk()->get($path))
            : null;
    }

    /**
     * A short code: the same content always gives the same one.
     * رمز قصير، والمحتوى نفسه يعطي الرمز نفسه دائمًا
     */
    private function hash(string $html): string
    {
        return substr(hash('sha256', $html), 0, 12);
    }

    /**
     * @return array<string, string>
     */
    private function locales(): array
    {
        $locales = array_keys(config('app.locales'));

        return array_combine($locales, $locales);
    }

    private static function fileUri(string $path): string
    {
        // The colon after a drive letter has to stay as it is.
        // النقطتان بعد حرف القرص تبقيان كما هما
        $path = str_replace('%3A', ':', implode('/', array_map(rawurlencode(...), explode('/', str_replace('\\', '/', $path)))));

        return 'file:///'.ltrim($path, '/');
    }
}
