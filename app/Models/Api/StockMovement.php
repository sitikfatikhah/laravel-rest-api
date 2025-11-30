<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id',
        'reference_number',
        'sku',   //get from product_table
        'name',  //get from product_table
        'brand',  //get from product_table
        'category_id',  //get from product_table
        'type',  //get from product_table
        'unit',  //get from product_table 
        'qty_in',  //get from purchase_table
        'buy_amount',  //get from purchase_table
        'qty_out',  //get from sale_table
        'sell_amount',  //get from sale_table
        'qty_balance',
        'balance_amount',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
