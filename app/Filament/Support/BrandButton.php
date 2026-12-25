<?php

namespace App\Filament\Support;

use Filament\Support\Colors\Color;
use Filament\Support\View\Components\ButtonComponent;
use Filament\Support\View\Components\ColorMaps\ButtonComponentColorMap;

/**
 * Filament paints a button in a pale shade when white text cannot be read on its lighter hover colour.
 * This one keeps the brand colour and turns darker on hover instead.
 * لوحة التحكم تجعل الزر باهتًا إذا لم يكن النص الأبيض واضحًا فوقه
 * وهذا الزر يحافظ على لون الموقع، ويصبح أغمق عند مرور الفأرة
 */
class BrandButton extends ButtonComponent
{
    public function getColorMap(array $color): array
    {
        if ($this->isOutlined) {
            return parent::getColorMap($color);
        }

        return ButtonComponentColorMap::make($color)
            ->minContrastRatio(Color::WCAG_AA_TEXT)
            ->lightBackground(bg: 600, hover: 500, alternateHover: 700)
            ->lightBackground(bg: 400, hover: 300, alternateHover: 500)
            ->darkBackground(bg: 600, hover: 500, alternateHover: 700)
            ->get();
    }
}
