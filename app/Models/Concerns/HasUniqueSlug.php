<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

// Product ve Category aynı slug mantığını kullanır (tekrar yazmamak için ortak)
trait HasUniqueSlug
{
    // Yazılan slug'ı (boşsa verilen adı) SEO uyumlu hale getirir ve benzersiz yapar
    public static function makeSlug(?string $typed, string $name): string
    {
        $slug = static::normalizeSlug($typed) ?: static::normalizeSlug($name) ?: 'item';

        $candidate = $slug;
        $i = 1;

        while (static::slugExists($candidate)) {
            $candidate = $slug . '-' . $i++;
        }

        return $candidate;
    }

    // Slug veritabanında kullanılıyor mu? (silinmiş kayıtlar dahil, benzersiz kısıt onları da sayar)
    public static function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $query = in_array(SoftDeletes::class, class_uses_recursive(static::class))
            ? static::withTrashed()
            : static::query();

        return $query->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();
    }

    public static function normalizeSlug(?string $text): string
    {
        // Türkçe harfleri İngilizce karşılıklarına çevir
        $tr = ['ç', 'Ç', 'ğ', 'Ğ', 'ı', 'İ', 'ö', 'Ö', 'ş', 'Ş', 'ü', 'Ü'];
        $en = ['c', 'c', 'g', 'g', 'i', 'i', 'o', 'o', 's', 's', 'u', 'u'];

        $slug = Str::slug(str_replace($tr, $en, (string) $text));

        // URL çok uzamasın
        return rtrim(substr($slug, 0, 100), '-');
    }
}