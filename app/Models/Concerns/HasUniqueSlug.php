<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Génère automatiquement un slug unique à partir de la colonne déclarée par slugSource()
 * (par défaut `name`), à la création et quand cette colonne change.
 */
trait HasUniqueSlug
{
    protected static function bootHasUniqueSlug(): void
    {
        static::saving(function ($model) {
            $source = $model->slugSource();

            if (blank($model->slug) || $model->isDirty($source)) {
                $model->slug = static::uniqueSlug((string) $model->{$source}, $model->getKey());
            }
        });
    }

    public function slugSource(): string
    {
        return 'name';
    }

    public static function uniqueSlug(string $value, $ignoreId = null): string
    {
        $base = Str::slug($value) ?: Str::lower(class_basename(static::class));
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
