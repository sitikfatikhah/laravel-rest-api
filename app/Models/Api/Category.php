<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
        'type', //enum create
        'slug'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
