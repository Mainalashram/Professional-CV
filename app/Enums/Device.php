<?php

namespace App\Enums;

/**
 * What a screenshot of a project was taken on. The site shows them in this order, each in a frame of its own.
 * الجهاز الذي التُقطت عليه صورة المشروع، والموقع يعرض الأجهزة بهذا الترتيب ولكل جهاز إطاره
 */
enum Device: string
{
    case Desktop = 'desktop';
    case Tablet = 'tablet';
    case Mobile = 'mobile';

    public function label(): string
    {
        return __("site.devices.{$this->value}");
    }

    public function icon(): string
    {
        return match ($this) {
            self::Desktop => 'heroicon-o-computer-desktop',
            self::Tablet => 'heroicon-o-device-tablet',
            self::Mobile => 'heroicon-o-device-phone-mobile',
        };
    }
}
