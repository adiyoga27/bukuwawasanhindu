<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use Auditable;

    /** Kategori FAQ: key => [judul, ikon Font Awesome] (urutan = urutan tampil). */
    public const CATEGORIES = [
        'digital' => ['Buku Digital', 'fa-tablet-alt'],
        'cetak' => ['Buku Cetak', 'fa-book'],
        'akun' => ['Akun', 'fa-user-circle'],
        'umum' => ['Umum', 'fa-info-circle'],
    ];

    protected $fillable = ['category', 'question', 'answer', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category][0] ?? ucfirst($this->category);
    }

    /**
     * FAQ aktif dikelompokkan per kategori (kategori kosong tidak ditampilkan).
     *
     * @return array<string, array{title:string, icon:string, items:array<int, array{0:string,1:string}>}>
     */
    public static function groups(): array
    {
        $byCat = static::active()->ordered()->get()->groupBy('category');
        $out = [];
        foreach (self::CATEGORIES as $key => [$title, $icon]) {
            if ($byCat->has($key)) {
                $out[$key] = ['title' => $title, 'icon' => $icon, 'items' => $byCat[$key]->map(fn ($f) => [$f->question, $f->answer])->all()];
            }
        }

        return $out;
    }

    /** Data terstruktur FAQPage untuk Google. */
    public static function jsonLd(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($items)->map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]])->values()->all(),
        ];
    }
}
