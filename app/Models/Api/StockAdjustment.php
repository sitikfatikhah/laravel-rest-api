<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class StockAdjustment extends Model
{
    protected $fillable = [
        'product_id',
        'adjust_qty',
        'reason',
        'adjustment_reff'
    ];

    // RELATION TO PRODUCT
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
