<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    //
    public function register(Request $request){
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::create($validated);

        return response()->json([
                'success' => true,
                'message' => "Berhasil membuat akun",
                'data' => $user,
            ]);
    }


    public function login(Request $request) {
        $login = Auth::attempt(['email' => $request->email, 'password' => $request->password]);
        if(!$login){
            return response()->json([
                'success' => false,
                'message' => "Gagal Login",
                'data' => null,
            ], 401);
        };
        
        $token =  Auth::user()->createToken('login')->plainTextToken;

        return response()->json([
                'success' => true,
                'message' => "Berhasil Login",
                'data' => $token,
            ]);
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => "Berhasil Logout",
            'data' => null,
        ]);
    }
}
