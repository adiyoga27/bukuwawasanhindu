<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DigitalBook extends Model
{
    use Auditable, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'author', 'category_id', 'page_count', 'price', 'promo_price', 'description',
        'cover', 'file_path', 'file_name', 'file_size', 'is_downloadable', 'is_active', 'meta_title', 'meta_description',
    ];

    protected $casts = [
        'is_downloadable' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'integer',
        'promo_price' => 'integer',
        'file_size' => 'integer',
    ];

    protected array $auditExclude = ['file_path'];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function owners()
    {
        return $this->belongsToMany(Customer::class, 'customer_books')->withTimestamps();
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function hasPromo(): bool
    {
        return $this->promo_price > 0 && $this->promo_price < $this->price;
    }

    public function finalPrice(): int
    {
        return $this->hasPromo() ? $this->promo_price : (int) $this->price;
    }

    public function isFree(): bool
    {
        return $this->finalPrice() === 0;
    }

    public function discountPercent(): int
    {
        return $this->hasPromo() && $this->price > 0 ? (int) round(($this->price - $this->promo_price) / $this->price * 100) : 0;
    }

    public function getCoverUrlAttribute(): string
    {
        return $this->cover ? url('storage/' . $this->cover) : url('assets/images/logo.jpg');
    }

    public function getFileSizeLabelAttribute(): string
    {
        $b = (int) $this->file_size;
        if ($b <= 0) {
            return '-';
        }

        return $b >= 1048576 ? number_format($b / 1048576, 1, ',', '.') . ' MB' : max(1, (int) round($b / 1024)) . ' KB';
    }

    public static function rupiah(int|float|null $n): string
    {
        return 'Rp' . number_format((float) $n, 0, ',', '.');
    }
}
