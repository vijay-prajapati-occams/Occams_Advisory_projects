<?php

namespace App\Actions\Catalog;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Builds a URL slug that is free in the model's table ("dubai", "dubai-2", "dubai-3", …).
 * Soft-deleted rows count as taken because the database unique index still sees them.
 */
final class UniqueSlug
{
    /**
     * @param  class-string<Model>  $model
     * @param  array<string, mixed>  $scope  extra column constraints (e.g. ['country_id' => 3] for regions)
     */
    public static function make(string $model, string $source, ?int $ignoreId = null, array $scope = [], int $max = 120): string
    {
        $base = Str::limit(Str::slug($source), $max, '') ?: 'item';
        $base = rtrim($base, '-');
        $slug = $base;
        $suffix = 2;

        while (self::taken($model, $slug, $ignoreId, $scope)) {
            $slug = Str::limit($base, $max - strlen((string) $suffix) - 1, '').'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /** @param  class-string<Model>  $model */
    private static function taken(string $model, string $slug, ?int $ignoreId, array $scope): bool
    {
        $query = $model::query()->where('slug', $slug);

        if (in_array(SoftDeletes::class, class_uses_recursive($model), true)) {
            $query->withTrashed();
        }

        foreach ($scope as $column => $value) {
            $query->where($column, $value);
        }

        if ($ignoreId !== null) {
            $query->whereKeyNot($ignoreId);
        }

        return $query->exists();
    }
}
