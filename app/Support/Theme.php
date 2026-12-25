<?php

namespace App\Support;

use Filament\Support\Colors\Color;

/**
 * Colours of the public site, all derived from the three chosen in the settings.
 * ألوان الموقع العام، وكلها محسوبة من الألوان الثلاثة المختارة في الإعدادات
 */
final class Theme
{
    /**
     * A little above the 4.5 WCAG asks for, so text stays readable on slightly tinted surfaces too.
     * أعلى قليلًا من الحد العالمي لوضوح النص، ليبقى مقروءًا على الخلفيات الملونة أيضًا
     */
    private const MIN_CONTRAST = 5.2;

    /**
     * The values app.css reads. partials/theme.blade.php writes them into every page.
     * القيم التي يقرؤها ملف التنسيق، وتُكتب داخل كل صفحة
     *
     * @return array<string, string> CSS custom properties
     */
    public static function variables(): array
    {
        $accent = setting('primary_color', '#10b981');
        $ink = setting('ink_color', '#0d1117');
        $paper = setting('paper_color', '#ffffff');

        return [
            '--accent' => $accent,
            // The text on a coloured button: paper or ink, whichever is easier to read.
            // النص فوق الزر الملوّن: لون الورق أو لون الحبر، أيهما أوضح
            '--on-accent' => Color::calculateContrastRatio($accent, $paper) >= Color::calculateContrastRatio($accent, $ink) ? $paper : $ink,
            '--accent-on-paper' => self::readable($accent, $paper, fallback: $ink),
            '--accent-on-ink' => self::readable($accent, $ink, fallback: $paper),
            '--ink' => $ink,
            '--paper' => $paper,
        ];
    }

    /**
     * The colour itself, or its closest shade that can be read on the background.
     * اللون نفسه، أو أقرب درجة منه يمكن قراءتها فوق الخلفية
     */
    private static function readable(string $color, string $background, string $fallback): string
    {
        if (Color::calculateContrastRatio($color, $background) >= self::MIN_CONTRAST) {
            return $color;
        }

        $palette = BrandPalette::from($color);
        $shade = Color::findShade($palette, $background, self::MIN_CONTRAST, shouldStartFromDarkest: ! Color::isLight($background));

        return $shade ? Color::convertToHex($palette[$shade]) : $fallback;
    }
}
