<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'supplier_id',
        'purchase_number',
        'product_id',
        'quantity',
        'product_unit',
        'purchase_price',
        'purchase_discount',// tambahkan discount
        'expired_date', //edit dari purchase_date menjadi expired_date.
        'total_amount',
        'status',
    ];

    public function Supplier(){
        return $this-> belongsTo(Supplier::class, 'supplier_id');
    }

    public function Product(){
        return $this->belongsTo(Product::class, 'product_id');
    }
}
