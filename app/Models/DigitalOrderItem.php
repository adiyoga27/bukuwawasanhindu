<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalOrderItem extends Model
{
    protected $fillable = ['digital_order_id', 'digital_book_id', 'title', 'price'];

    public function order()
    {
        return $this->belongsTo(DigitalOrder::class, 'digital_order_id');
    }

    public function book()
    {
        return $this->belongsTo(DigitalBook::class, 'digital_book_id')->withTrashed();
    }
}
