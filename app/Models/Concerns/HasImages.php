<?php

namespace App\Models\Concerns;

use App\Services\ImageService;

/**
 * Models list their image columns in $imageAttributes.
 * Each column holds the directory that ImageService wrote the sizes into.
 * Replaced pictures, and those of a deleted item, leave the disk.
 * كل موديل يكتب أسماء أعمدة صوره، وكل عمود يحفظ المجلد الذي فيه مقاسات الصورة
 * الصورة المستبدلة وصور العنصر المحذوف تُحذف من القرص
 */
trait HasImages
{
    protected static function bootHasImages(): void
    {
        static::updated(function (self $model) {
            foreach ($model->imageAttributes as $attribute) {
                if ($model->wasChanged($attribute)) {
                    app(ImageService::class)->delete($model->getOriginal($attribute));
                }
            }
        });

        static::deleted(function (self $model) {
            foreach ($model->imageAttributes as $attribute) {
                app(ImageService::class)->delete($model->getAttribute($attribute));
            }
        });
    }
}
