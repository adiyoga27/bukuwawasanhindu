<?php

namespace App\Models;

use App\Models\Concerns\Auditable;

use Illuminate\Database\Eloquent\Model;

class ProductGallery extends Model
{
    use Auditable;

    public function auditLabel(): string
    {
        $title = Product::withTrashed()->whereKey($this->product_id)->value('title');

        return 'Foto galeri · ' . ($title ?: 'buku #' . $this->product_id);
    }

    protected $fillable =[
        'product_id', 'image_path'
    ];
}
