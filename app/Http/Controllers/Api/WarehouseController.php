<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Warehouse::all();
        return response()->json(["message" => "list data", "data" => $data], 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|unique:warehouses,name',
            'location' => 'required'

        ]);
        $save = Warehouse::create($validated);
        return response()->json(["message" => "store data", "data" => $save], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Warehouse $warehouse)
    {
        return response()->json(["message" => "show data", "data" => $warehouse], 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'name' => 'required',
            'location' => 'required'
        ]);

        $warehouse->update($validated);

        return response()->json(["message" => "update data", "data" => $warehouse], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Warehouse $warehouse)
    {
        $warehouse->delete();
        return response()->json(["message" => "hapus data"], 200);
    }
}
