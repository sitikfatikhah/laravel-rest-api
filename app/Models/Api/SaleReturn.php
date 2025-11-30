<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class SaleReturn extends Model
{
    protected $fillable = [
        'customer_id',
        'invoice_number',
        'product_id',
        'qty',
        'price',
        'discount_id',
        'total_amount',
        'payment_status',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function discount()
    {
        return $this->belongsTo(Discount::class);
    }
}
