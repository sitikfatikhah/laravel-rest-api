<?php

namespace App\Models\Api;

use App\Models\Api\Expense;
use Illuminate\Database\Eloquent\Model;

class ChartOfAccount extends Model
{
    protected $fillable = [
        'account', //ex:1100 
        'name', //ex:nama akun
        'type', // jenis akun (asset, revenue, dll)
        'parent_id', //ex: Asset
        'description', //deskripsi
    ];

    public function expenses()
    {
        return $this->hasMany(Expense::class, 'coa_id');
    }

    // Relasi parent
    public function parent()
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id');
    }

    // Relasi children
    public function children()
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id');
    }

    // Artinya:
    // "Asset" adalah parent
    // "Current Asset" jadi child dari "Asset"
    // "Cash" dan "Bank" adalah child dari "Current Asset"
}
