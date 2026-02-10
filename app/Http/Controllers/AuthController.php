<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function login(Request $request)
    {
    $request->validate([
    'email' => 'required|email',
    'password' => 'required'
    ]);


    $user = User::where('email', $request->email)->first();


    if (!$user || !Hash::check($request->password, $user->password)) {
    return response()->json(['message' => 'Email atau password salah'], 401);
    }


    if ($user->role !== 'admin') {
    return response()->json(['message' => 'Akses ditolak. Bukan admin'], 403);
    }


    $token = $user->createToken('admin_token')->plainTextToken;


    return response()->json([
        'message' => 'Login berhasil',
        'token' => $token,
        'user' => $user
        ]);
    }
}