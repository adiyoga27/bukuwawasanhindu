<?php

namespace App\Models;

use App\Models\Concerns\Auditable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use Auditable;

    use SoftDeletes;
    protected $fillable = [
        'title',
        'author',
        'page_count',
        'category_id',
        'price',
        'discount',
        'rating',
        'description',
        'stars',
        'slug',
        'is_active',
        'thumbnail',
        'tokopedia',
        'shopee',
        'lazada',
        'tiktokshop',
        'keyword',
        'meta_title',
        'meta_description',
        'focus_keyword',
    ];

    /**
     * Get the category that owns the product.
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getCountStock(){
        // check table stock dengan product_id lalu sum (in-out) maka mendapatkan jumlah stock saat ini
        return $this->hasMany(Stock::class)->sum('in') - $this->hasMany(Stock::class)->sum('out');
    }
    public function galleries()
    {
        return $this->hasMany(ProductGallery::class,  'product_id','id');
    }

    public function stocks (){
        return $this->hasMany(Stock::class, 'product_id','id');
    }
      
}
