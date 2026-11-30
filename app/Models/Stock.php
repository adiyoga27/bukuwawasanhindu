<?php

namespace App\Models;

use App\Models\Concerns\Auditable;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use Auditable;

    public function auditLabel(): string
    {
        $title = Product::withTrashed()->whereKey($this->product_id)->value('title');

        return 'Stok ' . ($this->in > 0 ? 'masuk ' . $this->in : 'keluar ' . $this->out) . ' · ' . ($title ?: 'buku #' . $this->product_id);
    }

    protected $fillable = [
        'product_id',
        'in',
        'out',
        'description',
        'reference'
    ];

    /**
     * Get the product that owns the stock.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
