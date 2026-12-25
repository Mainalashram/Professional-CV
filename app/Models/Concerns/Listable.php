<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Items are ordered by dragging and shown or hidden with a switch in the panel.
 * عناصر تُرتب بالسحب في اللوحة، وتظهر أو تختفي بمفتاح
 */
trait Listable
{
    protected static function bootListable(): void
    {
        static::creating(function (self $model) {
            // A new item goes to the end of the list.
            // العنصر الجديد يوضع في آخر القائمة
            $model->sort_order ??= static::query()->max('sort_order') + 1;
        });
    }

    public function initializeListable(): void
    {
        $this->mergeCasts(['is_visible' => 'boolean', 'sort_order' => 'integer']);
    }

    /**
     * What the site shows: visible items, in the panel's order.
     * ما يعرضه الموقع: العناصر الظاهرة بترتيب اللوحة
     */
    public function scopeListed(Builder $query): void
    {
        $query->where('is_visible', true)->orderBy('sort_order')->orderBy('id');
    }
}
