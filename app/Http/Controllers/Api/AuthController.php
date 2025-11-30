<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * REGISTER
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            "message" => "register success",
            "data"    => $user
        ], 201);
    }

    /**
     * LOGIN
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah'],
            ]);
        }

        // Hapus token lama (opsional)
        $user->tokens()->delete();

        // Buat token baru
        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            "message" => "login success",
            "token"   => $token,
            "user"    => $user
        ], 200);
    }

    /**
     * LOGOUT
     */
    public function logout(Request $request)
    {
        // Hapus token yang digunakan saat ini
        $token = $request->user()->currentAccessToken();
        if (!$token) {
            return response()->json([
                "message" => "no active token found"
            ], 400);
        }
        $token->delete();

        return response()->json([
            "message" => "logout success"
        ], 200);
    }

    /**
     * GET PROFILE
     */
    public function profile(Request $request)
    {
        return response()->json([
            "message" => "profile data",
            "data"    => $request->user()
        ], 200);
    }

    /**
     * UPDATE PROFILE
     */
    public function profileUpdate(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'     => 'nullable|string|max:255',
            'email'    => 'nullable|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            "message" => "profile updated",
            "data"    => $user
        ], 200);
    }
}
