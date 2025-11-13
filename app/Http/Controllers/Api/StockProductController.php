<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\StockProduct;
use Illuminate\Http\Request;

class StockProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = StockProduct::all();
        return response()->json(["message" => "list data", "data" => $data], 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required',
            'stock' => 'required|integer|min:0'
        ]);
        $save = StockProduct::create($validated);
        return response()->json(["message" => "store data", "data" => $save], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(StockProduct $stockProduct)
    {
        return response()->json(["message" => "show data", "data" => $stockProduct], 200);
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockProduct $stockProduct)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required',
            'stock' => 'required|integer|min:0'
        ]);
        $stockProduct->update($validated);

        return response()->json(["message" => "update data", "data" => $stockProduct], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockProduct $stockProduct)
    {
        $stockProduct->delete();
        return response()->json(["message" => "hapus data"], 200);
    }
}
