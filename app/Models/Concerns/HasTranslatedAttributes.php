<?php

namespace App\Models\Concerns;

use Spatie\Translatable\HasTranslations;

/**
 * Setting a translatable attribute to a locale => value array replaces its translations,
 * dropping blank locales so reads fall back to the default language instead of an empty string.
 * للنصوص المترجمة: كل عمود يحفظ النص بكل اللغات، واللغة الفارغة لا تُحفظ
 * فيظهر مكانها نص اللغة الأساسية بدل فراغ
 */
trait HasTranslatedAttributes
{
    use HasTranslations {
        setAttribute as protected setTranslatableAttribute;
    }

    public function setAttribute($key, $value)
    {
        if (is_array($value) && ! array_is_list($value) && $this->isTranslatableAttribute($key)) {
            return $this->replaceTranslations($key, array_filter($value, self::hasContent(...)));
        }

        return $this->setTranslatableAttribute($key, $value);
    }

    /**
     * The rich editor saves an empty text as an empty paragraph.
     * محرر النصوص يحفظ النص الفارغ كفقرة فارغة
     */
    private static function hasContent(mixed $value): bool
    {
        return filled($value) && $value !== '<p></p>';
    }
}
