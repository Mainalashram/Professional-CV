<?php

// The three languages: the same texts everywhere, with none missing and none unused.
// اللغات الثلاث: النصوص نفسها في كل لغة، بدون نقص ولا زيادة

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

it('has the same texts in every language', function (string $file, array $translations) {
    $keys = fn (string $locale) => array_keys(Arr::dot(require lang_path("{$locale}/{$file}.php")));

    foreach ($translations as $locale) {
        expect($keys($locale))->toEqualCanonicalizing($keys('ar'));
    }
})->with([
    ['site', ['en', 'tr']],
    ['admin', ['en', 'tr']],
    ['mail', ['en', 'tr']],
    ['errors', ['en', 'tr']],
    // Laravel brings the English validation messages itself.
    // رسائل النماذج الإنجليزية موجودة في لارافيل نفسه
    ['validation', ['tr']],
]);

it('has every text the code asks for, and none it does not', function () {
    $code = collect(['app', 'resources/views'])
        ->flatMap(fn (string $folder) => File::allFiles(base_path($folder)))
        ->map(fn ($file) => $file->getContents())
        ->implode("\n");
    $texts = array_keys(Arr::dot(['site' => require lang_path('ar/site.php'), 'admin' => require lang_path('ar/admin.php'), 'mail' => require lang_path('ar/mail.php')]));

    preg_match_all('/[\'"]((?:site|admin|mail)\.[a-z0-9_.]+)[\'"]/', $code, $asked);
    // Keys finished by a variable, such as "site.nav.{$section}" and 'admin.dashboard.cv_'.$status.
    // مفاتيح يكتمل اسمها بمتغير
    preg_match_all('/[\'"]((?:site|admin|mail)\.[a-z0-9_.]*)(?:\{\$|\'\s*\.)/', $code, $prefixes);

    $missing = array_filter(array_unique($asked[1]), fn (string $key) => ! str_ends_with($key, '.') && trans($key, locale: 'ar') === $key
        && ! collect($texts)->contains(fn (string $text) => str_starts_with($text, $key)));
    $used = [...array_map(fn (string $key) => "{$key}.", $asked[1]), ...$prefixes[1]];
    $unused = array_filter($texts, fn (string $text) => ! collect($used)->contains(fn (string $prefix) => str_starts_with("{$text}.", $prefix)));

    expect(array_values($missing))->toBe([])->and(array_values($unused))->toBe([]);
});

it('says the same in every language of the first content', function () {
    $rows = collect(require database_path('seeders/data/cv.php'))->flatMap(fn (array $rows) => array_is_list($rows) ? $rows : [$rows]);
    // The same paragraphs, list items, bold words and numbers. Technology names are not translated at all.
    // الفقرات والقوائم والكلمات العريضة والأرقام نفسها، أما أسماء التقنيات فلا تُترجم
    $outline = fn (array|string $text) => is_array($text) ? $text : [Str::matchAll('/<\w+>/', $text)->all(), Str::matchAll('/\d+/', $text)->sort()->values()->all()];

    foreach ($rows as $row) {
        foreach (array_filter($row, fn (mixed $value) => is_array($value) && isset($value['ar'])) as $texts) {
            expect(array_keys($texts))->toBe(['ar', 'en', 'tr'])
                ->and($outline($texts['en']))->toBe($outline($texts['ar']))
                ->and($outline($texts['tr']))->toBe($outline($texts['ar']));
        }
    }
});
