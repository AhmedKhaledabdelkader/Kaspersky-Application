<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug()
    {
        static::saving(function ($model) {
            if ($model->isDirty('name')) {
                $model->slug = $model->generateSlug($model->name, $model->id);
            }

            if (!$model->exists && empty($model->slug) && !empty($model->name)) {
                $model->slug = $model->generateSlug($model->name, $model->id);
            }
        });
    }

    public function generateSlug(string $value, $ignoreId = null): string
    {
        $slug = Str::slug($value);
        $originalSlug = $slug;
        $count = 1;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }
}