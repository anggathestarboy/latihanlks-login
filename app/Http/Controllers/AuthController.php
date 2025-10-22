<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request) {
    $data = $request->validate([
                'name' => "required",
                'email' => "required",
                'password' => "required",
    ]);
    
    $data['password'] = Hash::make($data['password']);
    
        User::create($data);
        return response()->json($data);
    
    }
    
    
    
    public function login(Request $request) {
        $validasi = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        
        if (!Auth::attempt($validasi)) {
            return response()->json("Username atau Password salah");
        }
        
        $user = Auth::user();
        $token =  $user->createToken('auth_token')->plainTextToken;
        return response(["token" => $token]);
    }
    
    
    public function logout(Request $request) {
   
      

        $request->user()->currentAccessToken()->delete();
     
        return response()->json("berhasil keluar");
    
    }
}
