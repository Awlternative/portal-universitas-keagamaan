<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Menghasilkan slug URL unik otomatis dari kolom judul/nama saat menyimpan model.
 */
trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::saving(function (Model $model): void {
            /** @var self&Model $model */
            $sourceColumn = $model->slugSourceColumn();
            $sourceValue = (string) $model->getAttribute($sourceColumn);

            if (! $model->exists) {
                $seed = filled($model->getAttribute('slug')) ? (string) $model->getAttribute('slug') : $sourceValue;
                $model->setAttribute('slug', static::generateUniqueSlug($seed));

                return;
            }

            if (blank($model->getAttribute('slug')) || ($model->isDirty($sourceColumn) && ! $model->isDirty('slug'))) {
                $model->setAttribute('slug', static::generateUniqueSlug($sourceValue, $model->getKey()));
            } elseif ($model->isDirty('slug')) {
                $model->setAttribute('slug', static::generateUniqueSlug((string) $model->getAttribute('slug'), $model->getKey()));
            }
        });
    }

    public static function generateUniqueSlug(string $source, int|string|null $ignoreId = null): string
    {
        $maxLength = (new static)->slugMaxLength();
        $base = Str::slug($source);

        if ($base === '') {
            $base = Str::lower(class_basename(static::class));
        }

        $base = Str::limit($base, $maxLength, '');
        $base = rtrim($base, '-');
        $slug = $base;
        $counter = 2;

        while (static::slugExists($slug, $ignoreId)) {
            $suffix = '-'.$counter;
            $trimmedBase = rtrim(substr($base, 0, max(1, $maxLength - strlen($suffix))), '-');
            $slug = $trimmedBase.$suffix;
            $counter++;
        }

        return $slug;
    }

    protected static function slugExists(string $slug, int|string|null $ignoreId = null): bool
    {
        return static::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();
    }

    protected function slugSourceColumn(): string
    {
        return 'title';
    }

    protected function slugMaxLength(): int
    {
        return 180;
    }
}
