<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $fillable = [
        'name',
        'product_id',
        'percentage',
        'amount',
        'start_date',
        'end_date',
        'type',
        'active',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
