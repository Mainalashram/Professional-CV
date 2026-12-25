<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Public activity of the GitHub account in the settings.
 * It is fetched after a page has been sent, so visitors never wait for GitHub, and the last known answer survives an outage.
 * النشاط العام لحساب جيت هاب المكتوب في الإعدادات
 * يُجلب بعد إرسال الصفحة فلا ينتظره الزائر، وإذا تعطّل جيت هاب يبقى آخر رد محفوظ
 */
class GitHubProfile
{
    /**
     * Twelve hours, in seconds. Then a new answer is fetched.
     * اثنتا عشرة ساعة بالثواني، وبعدها يُطلب رد جديد
     */
    private const FRESH_FOR = 43200;

    /**
     * How long a failed or running refresh keeps the next page views from trying again.
     * عشر دقائق بالثواني قبل إعادة المحاولة إذا فشل الطلب
     */
    private const RETRY_AFTER = 600;

    /**
     * How many repositories and languages the page shows.
     * عدد المشاريع واللغات التي تعرضها الصفحة
     */
    private const RECENT = 4;

    private const LANGUAGES = 5;

    /**
     * What is known now. When it is old, a refresh starts after the page has been sent.
     * المعلومات المحفوظة الآن، وإذا كانت قديمة يبدأ تحديثها بعد إرسال الصفحة
     *
     * @return array{repositories: int, languages: array<string, int>, recent: list<array{name: string, url: string, description: ?string, language: ?string, pushed_at: string}>}|null
     */
    public function summary(): ?array
    {
        if (blank($username = setting('github_username'))) {
            return null;
        }

        $cached = Cache::get($key = self::cacheKey($username));

        if (($cached['fetched_at'] ?? 0) < time() - self::FRESH_FOR && Cache::add("{$key}:refreshing", true, self::RETRY_AFTER)) {
            defer(fn () => $this->refresh($username));
        }

        return $cached['summary'] ?? null;
    }

    /**
     * Asks GitHub for the public repositories, without forks. A failure is only written to the log.
     * يطلب المشاريع العامة من جيت هاب بدون المنسوخة، وإذا فشل يُكتب الخطأ في السجل فقط
     */
    public function refresh(string $username): void
    {
        rescue(function () use ($username) {
            $repositories = Http::acceptJson()
                ->withUserAgent('Laravel')
                ->connectTimeout(3)
                ->timeout(8)
                ->get('https://api.github.com/users/'.rawurlencode($username).'/repos', ['per_page' => 100, 'sort' => 'pushed'])
                ->throw()
                ->collect()
                ->reject(fn (array $repository) => $repository['fork']);

            Cache::forever(self::cacheKey($username), ['fetched_at' => time(), 'summary' => $this->summarize($repositories)]);
        });
    }

    /**
     * Keeps only what the page shows.
     * يحتفظ فقط بما تعرضه الصفحة
     */
    private function summarize(Collection $repositories): ?array
    {
        if ($repositories->isEmpty()) {
            return null;
        }

        return [
            'repositories' => $repositories->count(),
            'languages' => $repositories->pluck('language')->filter()->countBy()->sortDesc()->take(self::LANGUAGES)->all(),
            'recent' => $repositories->take(self::RECENT)->map(fn (array $repository) => [
                'name' => $repository['name'],
                'url' => $repository['html_url'],
                'description' => $repository['description'],
                'language' => $repository['language'],
                'pushed_at' => $repository['pushed_at'],
            ])->values()->all(),
        ];
    }

    private static function cacheKey(string $username): string
    {
        return 'github:'.strtolower($username);
    }
}
