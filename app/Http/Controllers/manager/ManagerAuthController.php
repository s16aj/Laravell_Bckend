<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Models\Manager;

class ManagerAuthController extends Controller
{
    

    public function login(Request $request)
    {
        $credentials = $request->only('userName', 'password');

        try {
            if (!$token = auth('manager')->attempt($credentials)) {
                return response()->json(['error' => 'Invalid credentials'], 401);
            }
        } catch (JWTException $e) {
            return response()->json(['error' => 'Could not create token'], 500);
        }

        return response()->json([
            'token' => $token,
            'expires_in' => auth('manager')->factory()->getTTL() * 60000,
        ]);
    }

    public function logout()
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
        } catch (JWTException $e) {
            return response()->json(['error' => 'Failed to logout, please try again'], 500);
        }

        return response()->json(['message' => 'Successfully logged out']);
    }

    public function getUser()
    {
        try {
            $user =  auth('manager')->user();
            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }
            return response()->json($user);
        } catch (JWTException $e) {
            return response()->json(['error' => 'Failed to fetch manager profile'], 500);
        }
    }

    public function updateUser(Request $request)
    {
        try {
            $input = $request->validate([
                'password' => 'required|min:6|confirmed',
                
            ]);
            $user = Manager::where('id', auth('manager')->id())->first();
            $user->update([
                'password' => $input['password'],
            ]);
            return response()->json($user);
        } catch (JWTException $e) {
            return response()->json(['error' => 'Failed to update manager'], 500);
        }
    }
}
