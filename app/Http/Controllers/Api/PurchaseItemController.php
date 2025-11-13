<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\PurchaseItem;
use Illuminate\Http\Request;

class PurchaseItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = PurchaseItem::all();
        return response()->json(["message" => "list data", "data" => $data], 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id'   => 'required|exists:suppliers,id',
            'invoice_number' => 'required|string|max:100',
            'purchase_order' => 'required|string|max:100',
            'total_amount'   => 'required|numeric|min:0',
            'status'         => 'required|string'

        ]);
        $save = PurchaseItem::create($validated);
        return response()->json(["message" => "store data", "data" => $save], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(PurchaseItem $purchaseItem)
    {
        return response()->json(["message" => "show data", "data" => $purchaseItem], 200);
    }

   
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PurchaseItem $purchaseItem)
    {
         $validated = $request->validate([
            'supplier_id'   => 'required|exists:suppliers,id',
            'invoice_number' => 'required|string|max:100',
            'purchase_order' => 'required|string|max:100',
            'total_amount'   => 'required|numeric|min:0',
            'status'         => 'required|string'
        ]);

        $purchaseItem->update($validated);

        return response()->json(["message" => "update data", "data" => $purchaseItem], 200);
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PurchaseItem $purchaseItem)
    {
        $purchaseItem->delete();
        return response()->json(["message" => "hapus data"], 200);
    }
}
