<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerBook extends Model
{
    protected $fillable = ['customer_id', 'digital_book_id', 'digital_order_id', 'last_page', 'last_read_at'];

    protected $casts = ['last_read_at' => 'datetime'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function book()
    {
        return $this->belongsTo(DigitalBook::class, 'digital_book_id');
    }
}
