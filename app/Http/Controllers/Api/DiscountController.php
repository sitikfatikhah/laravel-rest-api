<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\Discount;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Discount::all();
        return response()->json(["message" => "list data", "data" => $data], 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'product_id' => 'nullable|exists:products,id',
            'percentage' => 'required|numeric|min:0',
            'amount' => 'required|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'type' => 'required|in:percentage,fixed',
            'active' => 'required|boolean'
        ]);

        $save = Discount::create($validated);
        $save->load('product');
        return response()->json(["message" => "store data", "data" => $save], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Discount $discount)
    {
        return response()->json(["message" => "show data", "data" => $discount], 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Discount $discount)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'product_id' => 'nullable|exists:products,id',
            'percentage' => 'nullable|numeric|min:0',
            'amount' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'type' => 'required|in:percentage,fixed',
            'active' => 'required|boolean'
        ]);

        $discount->update($validated);

        return response()->json(["message" => "update data", "data" => $discount], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Discount $discount)
    {
        $discount->delete();
        return response()->json(["message" => "hapus data"], 200);
    }
}
