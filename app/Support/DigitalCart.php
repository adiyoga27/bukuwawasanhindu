<?php

namespace App\Support;

use App\Models\DigitalBook;
use Illuminate\Support\Collection;

/**
 * Keranjang buku digital (disimpan di session; tiap buku cukup 1 kali).
 */
class DigitalCart
{
    private const KEY = 'digital_cart';

    public static function ids(): array
    {
        return array_values(array_unique(array_map('intval', (array) session(self::KEY, []))));
    }

    public static function count(): int
    {
        return count(self::ids());
    }

    public static function has(int $id): bool
    {
        return in_array($id, self::ids(), true);
    }

    public static function add(int $id): void
    {
        $ids = self::ids();
        if (!in_array($id, $ids, true)) {
            $ids[] = $id;
        }
        session([self::KEY => array_slice($ids, -50)]);
    }

    public static function remove(int $id): void
    {
        session([self::KEY => array_values(array_diff(self::ids(), [$id]))]);
    }

    public static function set(array $ids): void
    {
        session([self::KEY => array_values(array_unique(array_map('intval', $ids)))]);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    /** Buku aktif di keranjang (buku yang sudah dinonaktifkan/dihapus otomatis dibuang). */
    public static function books(): Collection
    {
        $ids = self::ids();
        if (!$ids) {
            return collect();
        }
        $books = DigitalBook::active()->whereIn('id', $ids)->get();
        if ($books->count() !== count($ids)) {
            self::set($books->pluck('id')->all());
        }

        return $books;
    }
}
