<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request){
        $validate = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|string|email|max:255|unique:users,email',
            'password'=>'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'=>$validate['name'],
            'email'=>$validate['email'],
            'password'=>Hash::make($validate['password']),
            'role'=>'user',
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message'=>'Registrasi berhasil',
            'token'=>$token,
            'user'=>$user,
        ], 201);
    }

    public function login(Request $request){
        $validate = $request->validate([
            'email'=>'required|email',
            'password'=>'required|string',
        ]);

        $user = User::where('email', $validate['email'])->first();

        if(!$user || !Hash::check($validate['password'], $user->password)){
            throw ValidationException::withMessages([
                'email' => ['email atau password salah.']
            ]);
        }

        $user->tokens()->delete();
        $token = $user->createToken('api-token')->plainTextToken;   

        return response()->json([
            'message'=>'Login berhasil',
            'token'=>$token,
            'user'=>$user,
        ], 200);
    }

    public function me(Request $request){
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'message' => 'Tidak ada user yang sedang login.'
            ], 401);
        }

        $token = $user->currentAccessToken();

        if ($token) {
            $token->delete();
        }

        return response()->json([
            'message' => 'Logout berhasil.'
        ], 200);
    }

}
