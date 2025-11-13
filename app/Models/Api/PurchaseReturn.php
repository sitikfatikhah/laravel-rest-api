<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class PurchaseReturn extends Model
{
    protected $fillable = [
        'purchase_id',
        'return_date',
        'total_amount',
        'reason',
    ];
}
