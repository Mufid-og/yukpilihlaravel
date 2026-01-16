<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;

class AuthController extends Controller
{
    public function login(Request $request){
        $validate = $request->validate([
            'username' => 'required',
            'password' => 'required|min:6',
        ]);

        if(!Auth::attempt($validate)) {
            return response()->json([
                'message' => 'username or password incorrect'
            ], 401);
        };

        $user = Auth::user();
        $token = $user->createToken('token')->plainTextToken;

        return response()->json([
            'message' => 'login success',
            'is_default_password' => $user->is_default_password,
            'token' => $token
        ], 200);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'logout success'
        ]);
    }

    public function changePassword(Request $request){
        $request->validate([
            'old_password' => 'required|min:6',
            'new_password' => 'required|min:6|confirmed',
            'new_password_confirmation' => 'required|min:6',
        ]);

        $user = Auth::user();

        if(!Hash::check($request->old_password, $user->password)){
            return response()->json([
                'message' => 'old password is incorrect'
            ], 401);
        }

        $user->update([
            'password' => $request->new_password,
            'is_default_password' => false,
        ]);

        return response()->json([
            'message' => 'change password is success'
        ], 200);
    }
}
