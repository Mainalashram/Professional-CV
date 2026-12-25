<?php

namespace App\Filament\Support;

use Closure;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

/**
 * Helpers for content in several languages: tabs, text editor and search.
 * أدوات المحتوى متعدد اللغات: التبويبات ومحرر النصوص والبحث
 */
final class Translated
{
    /**
     * One tab per site language. The callback builds that language's fields; only the default language is required.
     * تبويب لكل لغة من لغات الموقع، والمطلوب هو اللغة الأساسية فقط
     *
     * @param  Closure(string $locale, bool $isDefault): array<mixed>  $fields
     */
    public static function tabs(Closure $fields): Tabs
    {
        $tabs = [];

        foreach (config('app.locales') as $code => $locale) {
            $tabs[] = Tab::make($locale['name'])
                ->extraAttributes(['dir' => $locale['dir'], 'lang' => $code])
                ->schema($fields($code, $code === config('app.default_locale')));
        }

        return Tabs::make('locales')->tabs($tabs)->columnSpanFull();
    }

    /**
     * Text with only the formatting the site's design has a place for.
     * محرر نصوص فيه فقط التنسيقات التي يدعمها تصميم الموقع
     */
    public static function richText(string $name): RichEditor
    {
        return RichEditor::make($name)->toolbarButtons([['bold', 'italic', 'link'], ['bulletList'], ['undo', 'redo']]);
    }

    /**
     * Table search across every language of the given JSON columns.
     * البحث في الجدول يشمل النص بكل اللغات
     *
     * @return Closure(Builder, string): Builder
     */
    public static function search(string ...$columns): Closure
    {
        return fn (Builder $query, string $search): Builder => $query->where(function (Builder $query) use ($columns, $search) {
            // Inside JSON, MySQL tells "Ataket" from "ataket" unless it is given a collation.
            // بدون هذا الضبط تفرّق قاعدة البيانات بين الحروف الكبيرة والصغيرة في النصوص المترجمة
            $collation = $query->getConnection()->getConfig('collation');
            $comparison = ($collation ? " collate {$collation}" : '').' like ?';

            foreach ($columns as $column) {
                foreach (array_keys(config('app.locales')) as $locale) {
                    $query->orWhereRaw($query->getGrammar()->wrap("{$column}->{$locale}").$comparison, ["%{$search}%"]);
                }
            }
        });
    }
}
