<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api\ChartOfAccount;
use Illuminate\Http\Request;

class ChartOfAccountController extends Controller
{
    // GET all
    public function index()
    {
        return response()->json([
            "message" => "List of COA",
            "data" => ChartOfAccount::with('children')->latest()->get() // ← pakai model, bukan controller
        ], 200);
    }

    // POST create
    public function store(Request $request)
    {
        if (is_array($request->account)) {
            $coas = [];
            foreach ($request->account as $item) {
                $coas[] = ChartOfAccount::create($item);
            }
            return response()->json([
                "message" => "Bulk COA inserted",
                "data" => $coas
            ], 201);
        }

        // fallback single insert
        $validated = $request->validate([
            'account' => 'required|string|max:50|unique:chart_of_accounts,account',
            'name'    => 'required|string|max:255',
            'type'    => 'required|string'
        ]);

        $coa = ChartOfAccount::create($validated);

        return response()->json([
            "message" => "COA created successfully",
            "data"    => $coa
        ], 201);
    }



    // GET detail
    public function show(ChartOfAccount $chartOfAccount)
    {
        return response()->json([
            "message" => "COA detail",
            "data"    => $chartOfAccount->load('children')
        ], 200);
    }

    // PUT update
    public function update(Request $request, ChartOfAccount $chartOfAccount)
    {
        $validated = $request->validate([
            'account'     => 'required|string|max:50|unique:chart_of_accounts,account,' . $chartOfAccount->id,
            'name'        => 'required|string|max:255',
            'type'        => 'required|string',
            'parent_id'   => 'nullable|exists:chart_of_accounts,id',
            'description' => 'nullable|string',
        ]);

        $chartOfAccount->update($validated);

        return response()->json([
            "message" => "COA updated successfully",
            "data"    => $chartOfAccount->fresh()
        ], 200);
    }

    // DELETE
    public function destroy(ChartOfAccount $chartOfAccount)
    {
        if ($chartOfAccount->children()->exists()) {
            return response()->json([
                "message" => "Cannot delete COA with child accounts"
            ], 422);
        }

        $chartOfAccount->delete();

        return response()->json([
            "message" => "COA deleted successfully"
        ], 200);
    }
}
