<?php

namespace App\Support;

use Filament\Support\Colors\Color;

/**
 * Filament's own palette keeps only the hue, which turns a deep brand colour into a light one.
 * from() keeps the exact brand colour at shade 600, the shade Filament uses for primary buttons.
 * لوحة التحكم تحوّل اللون الغامق إلى لون أفتح منه
 * وهذا الملف يحافظ على لون الموقع كما هو في الأزرار
 */
class BrandPalette
{
    private const BASE_SHADE = 600;

    /**
     * Lightness and chroma of Filament's default scale.
     * الإضاءة وقوة اللون لكل درجة في السلّم الافتراضي
     */
    private const SCALE = [
        50 => [0.977, 0.014],
        100 => [0.950, 0.033],
        200 => [0.905, 0.063],
        300 => [0.840, 0.106],
        400 => [0.754, 0.150],
        500 => [0.683, 0.170],
        600 => [0.598, 0.169],
        700 => [0.515, 0.149],
        800 => [0.446, 0.123],
        900 => [0.395, 0.100],
        950 => [0.278, 0.071],
    ];

    /**
     * Lightness of a standard neutral scale, used to space the steps between paper and ink.
     * إضاءة الدرجات المحايدة، لتوزيع الخطوات بين لون الورق ولون الحبر
     */
    private const NEUTRAL_LIGHTNESS = [
        50 => 0.985, 100 => 0.970, 200 => 0.922, 300 => 0.870, 400 => 0.708, 500 => 0.556,
        600 => 0.439, 700 => 0.371, 800 => 0.269, 900 => 0.205, 950 => 0.145,
    ];

    /**
     * Eleven shades of one colour, from very light (50) to very dark (950).
     * إحدى عشرة درجة من لون واحد، من الفاتح جدًا إلى الغامق جدًا
     *
     * @return array<int, string>
     */
    public static function from(string $hex): array
    {
        [$lightness, $chroma, $hue] = sscanf(Color::convertToOklch($hex), 'oklch(%f %f %f)');
        [$baseLightness, $baseChroma] = self::SCALE[self::BASE_SHADE];
        [$lightest] = self::SCALE[50];

        $palette = [];

        foreach (self::SCALE as $shade => [$scaleLightness, $scaleChroma]) {
            $shadeLightness = $scaleLightness >= $baseLightness
                ? $lightness + ($scaleLightness - $baseLightness) / ($lightest - $baseLightness) * ($lightest - $lightness)
                : $lightness * $scaleLightness / $baseLightness;

            $palette[$shade] = sprintf('oklch(%.4f %.4f %.4f)', $shadeLightness, $chroma * $scaleChroma / $baseChroma, $hue);
        }

        return $palette;
    }

    /**
     * A neutral scale running from the paper colour (shade 50) to the ink colour (shade 950).
     * Filament paints light pages with gray-50 and dark pages with gray-950, so the two swap in dark mode.
     * درجات محايدة تبدأ بلون الورق وتنتهي بلون الحبر
     * الصفحات الفاتحة تأخذ أول درجة والداكنة آخر درجة، فيتبادلان في الوضع الداكن
     *
     * @return array<int, string>
     */
    public static function neutral(string $paper, string $ink): array
    {
        $from = sscanf(Color::convertToOklch($paper), 'oklch(%f %f %f)');
        $to = sscanf(Color::convertToOklch($ink), 'oklch(%f %f %f)');
        $palette = [];

        foreach (self::NEUTRAL_LIGHTNESS as $shade => $scaleLightness) {
            $progress = (self::NEUTRAL_LIGHTNESS[50] - $scaleLightness) / (self::NEUTRAL_LIGHTNESS[50] - self::NEUTRAL_LIGHTNESS[950]);
            [$lightness, $chroma, $hue] = array_map(fn (float $start, float $end) => $start + ($end - $start) * $progress, $from, $to);

            $palette[$shade] = sprintf('oklch(%.4f %.4f %.4f)', $lightness, $chroma, $hue);
        }

        return $palette;
    }
}
