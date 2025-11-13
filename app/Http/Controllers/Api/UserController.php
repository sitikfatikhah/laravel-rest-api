<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = User::all();
        return response()->json(["message" => "list data", "data" => $data], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:50',
            'email' => 'required|unique:users|max:100',
            'password' => 'required|min:6|max:20'
        ]);

        $save = User::create($validated);
        return response()->json(["message" => "store data", "data" => $save], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = User::find($id);
        return response()->json(["message" => "show data", "data" => $data], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:50',
            'email' => 'required|max:100|unique:users,email,' . $id,
            'password' => 'required|min:6|max:20'
        ]);

        $find = User::find($id);
        $save = $find->update($validated);

        return response()->json(["message" => "update data", "data" => ["id" => $id, "data" => $save]], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $destroy = User::find($id);
        $destroy->delete();
        return response()->json(["message" => "hapus data", "data" => $destroy], 200);
    }
}
