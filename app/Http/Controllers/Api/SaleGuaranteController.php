<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\SaleGuarante;
use Illuminate\Http\Request;

class SaleGuaranteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = SaleGuarante::all();
        return response()->json(["message" => "list data", "data" => $data], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(SaleGuarante $saleGuarante)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SaleGuarante $saleGuarante)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SaleGuarante $saleGuarante)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SaleGuarante $saleGuarante)
    {
        //
    }
}
