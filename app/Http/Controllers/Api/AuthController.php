<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request) : JsonResponse {
        try {
            $request->validate([
                'username' => 'required',
                'password' => 'required|min:8'
            ]);

            $user = User::where('username', $request->username)->first();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data not found',
                ], 401);
            }

            $credentials = request(['username', 'password']);
            if(!Auth::attempt($credentials)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => true,
                'data' => $user,
                'token' => $token,
                'message' => 'Login succesfully',
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'data' => $th->getMessage(),
                'message' => 'Something wrong',
            ], 500);
        }
    }

    public function me() : JsonResponse {
        try {
            $user = User::whereId(Auth::user()->id)->first();
            
            return response()->json([
                'status' => true,
                'data' => $user,
                'message' => 'Data show succesfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'data' => $th->getMessage(),
                'message' => 'Something wrong',
            ], 500);
        }
    }

    public function logout(Request $request) : JsonResponse {
        try {
            $user = $request->user();
            $user->currentAccessToken()->delete();
            
            return response()->json([
                'status' => true,
                'message' => 'Logout succesfully',
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'data' => $th->getMessage(),
                'message' => 'Something wrong',
            ], 500);
        }
    }
}
