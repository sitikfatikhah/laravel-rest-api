<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->get(); // urutkan dari terbaru
        return response()->json([
            "message" => "list data",
            "data" => $products
        ], 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'sku'           => 'required|string|max:255',
            'barcode'       => 'required|string|max:255',
            'name'          => 'required|string|max:255',
            'brand'         => 'required|string|max:255',
            'type'          => 'nullable|string|max:50',
            'specification' => 'nullable|string',
            'min_stock'     => 'nullable|numeric|min:0',
            'buy_price'     => 'nullable|numeric|min:0',
            'sell_price'    => 'required|numeric|min:0',
            'unit'          => 'required|string|max:50',
            'is_active'     => 'required|boolean',
        ]);
        $save = Product::create($validated);
        return response()->json(["message" => "store data", "data" => $save], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return response()->json(["message" => "show data", "data" => $product], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'sku'           => 'sometimes|required|string|max:255|unique:products,sku,' . $product->id,
            'barcode'       => 'sometimes|required|string|max:255|unique:products,barcode,' . $product->id,
            'name'          => 'sometimes|required|string|max:255',
            'brand'         => 'sometimes|required|string|max:255',
            'type'          => 'nullable|string|max:50',
            'specification' => 'nullable|string',
            'min_stock'     => 'nullable|numeric|min:0',
            'buy_price'     => 'nullable|numeric|min:0',
            'sell_price'    => 'required|numeric|min:0',
            'unit'          => 'required|string|max:50',
            'is_active'     => 'required|boolean',
        ]);

        $product->update($validated);

        return response()->json(["message" => "update data", "data" => $product], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(["message" => "hapus data"], 200);
    }
}
