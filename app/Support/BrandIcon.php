<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\HtmlString;

/**
 * Single-colour logos of technologies and social networks: every SVG in resources/svg/brands, chosen by file name.
 * A logo's official colour is kept in the "color" attribute of its file.
 * شعارات التقنيات ومواقع التواصل، وكل ملف في مجلد الشعارات يُختار باسمه
 * واللون الرسمي للشعار محفوظ داخل ملفه
 */
final class BrandIcon
{
    /** @var array<string, string>|null */
    private static ?array $options = null;

    /**
     * Every logo in the folder: the list the panel offers.
     * كل الشعارات الموجودة في المجلد، وهي القائمة التي تعرضها اللوحة
     *
     * @return array<string, string> file name => title
     */
    public static function options(): array
    {
        return self::$options ??= collect(File::glob(resource_path('svg/brands/*.svg')))
            ->mapWithKeys(function (string $path) {
                $name = basename($path, '.svg');

                return [$name => preg_match('#<title>(.+?)</title>#', File::get($path), $match) ? html_entity_decode($match[1]) : $name];
            })
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->all();
    }

    /**
     * The logo that belongs to a tag such as "Laravel 12" or ".NET Framework", found by its title.
     * الشعار المناسب لاسم التقنية، ويُعرف من عنوان ملفه
     */
    public static function matching(string $tag): ?string
    {
        $names = array_flip(array_map(mb_strtolower(...), self::options()));
        $words = explode(' ', mb_strtolower(trim($tag)));

        while ($words !== []) {
            if ($name = $names[implode(' ', $words)] ?? null) {
                return $name;
            }

            // Nothing found, so the last word goes: after "Laravel 12" comes "Laravel".
            // لم يوجد شعار، فتُحذف آخر كلمة ويُبحث من جديد
            array_pop($words);
        }

        return null;
    }

    /**
     * The icon's markup, hidden from screen readers because its label is always written next to it.
     * It takes the colour of the text around it, unless the official colour is asked for.
     * كود الشعار، وهو مخفي عن قارئات الشاشة لأن اسمه مكتوب بجانبه
     * يأخذ لون النص حوله، إلا إذا طُلب لونه الرسمي
     */
    public static function svg(?string $name, bool $inBrandColor = false): ?HtmlString
    {
        $path = resource_path('svg/brands/'.basename((string) $name).'.svg');

        if (blank($name) || ! File::exists($path)) {
            return null;
        }

        $svg = preg_replace(['#<title>.*?</title>#s', '#<svg([^>]*)>#'], ['', '<svg$1 class="icon" fill="currentColor" aria-hidden="true">'], File::get($path));

        return new HtmlString(preg_replace($inBrandColor ? '# role="img"#' : '# role="img"| color="[^"]*"#', '', $svg));
    }
}
