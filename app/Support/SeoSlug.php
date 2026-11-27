<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class SeoSlug
{
    /**
     * Buat slug unik untuk model. Jika $ignoreId diberikan, record tersebut
     * tidak dihitung bentrok (supaya slug tidak berubah saat edit).
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function unique(string $modelClass, ?string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug((string) $source) ?: Str::random(8);
        $slug = $base;
        $counter = 1;

        while (static::exists($modelClass, $slug, $ignoreId)) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private static function exists(string $modelClass, string $slug, ?int $ignoreId): bool
    {
        $query = in_array(SoftDeletes::class, class_uses_recursive($modelClass))
            ? $modelClass::withTrashed()
            : $modelClass::query();

        return $query->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();
    }
}
