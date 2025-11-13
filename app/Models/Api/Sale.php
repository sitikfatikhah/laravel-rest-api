<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'customer_id',
        'invoice_number',
        'sale_date',
        'product_id',
        'price',
        'qty',
        'discount_id',
        'total_amount',
        'payment_status'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function discount()
    {
        return $this->belongsTo(Discount::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
