<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // ellenőrzés
        $validator = Validator::make($request->all(), [ //faszádos
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:2|confirmed'
        ]);

        // dd($request);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // nincs hiba
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'Customer'
        ]);
        $token = $user->createToken('titkos jelszó')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'user' => $user
        ], 201); // 201 Created
    }

    public function login(Request $request)
    {
        $credential = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($credential)) {
            return response()->json(['message' => 'Hibás email cím vagy jelszó!'], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('titkos jelszó')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'user' => $user
        ], 200);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sikeres kijelentkezés'],200);
    }

    public function index(){
        $users = User::all();
        return response()->json($users,200);
    }

}
