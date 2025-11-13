<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Supplier::all();
        return response()->json(["message" => "list data", "data" => $data], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:150',
            'contact_person'  => 'required|string|max:150',
            'phone'           => 'required|string|max:50',
            'email'           => 'required|email|max:150',
            'address'         => 'required|string'
        ]);
        $save = Supplier::create($validated);
        return response()->json(["message" => "store data", "data" => $save], 201);
    
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        return response()->json(["message" => "show data", "data" => $supplier], 200);
    
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required',
            'contact_person' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'address' => 'required'
        ]);

        $supplier->update($validated);

        return response()->json(["message" => "update data", "data" => $supplier], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return response()->json(["message" => "hapus data"], 200);
    }
}
