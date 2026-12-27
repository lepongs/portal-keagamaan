<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Generates a unique slug automatically from a title-like attribute.
 */
trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::saving(function (Model $model): void {
            $sourceColumn = $model->slugSourceColumn();
            $slug = $model->getAttribute('slug');

            // Selalu buat slug otomatis jika kosong, atau perbarui saat judul berubah
            // dan slug tidak ditentukan secara eksplisit.
            if (blank($slug) || ($model->exists && $model->isDirty($sourceColumn) && ! $model->isDirty('slug'))) {
                $model->setAttribute('slug', static::uniqueSlug((string) $model->getAttribute($sourceColumn), $model->getKey()));
            }
        });
    }

    protected function slugSourceColumn(): string
    {
        return 'title';
    }

    public static function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'konten';
        $slug = $base;
        $suffix = 2;

        while (static::slugExists($slug, $ignoreId)) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    private static function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $query = static::query()->where('slug', $slug);

        if ($ignoreId !== null) {
            $query->whereKeyNot($ignoreId);
        }

        return $query->exists();
    }
}
