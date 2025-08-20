<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'      => 'required|string|max:255',
                'username'  => 'required|string|max:255|unique:users,username',
                'role'      => 'required|integer',
                'is_active' => 'boolean',
                'email'     => 'required|string|email|max:255|unique:users,email',
                'password'  => 'required|string|min:8|confirmed',
            ]);

            $validated['is_active'] = true;

            $user = User::create($validated);
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status'  => true,
                'message' => 'User registered successfully',
                'user'    => $user,
                'token'   => $token
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Login user and issue token
     */
    public function login(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required|string|max:255',
                'password' => 'required|string',
            ]);

            if (!Auth::attempt($request->only('username', 'password'))) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Invalid credentials'
                ], 401);
            }

            $user = User::where('username', $request->username)->first();
            $user->update(['is_active' => true]);
            if($user->is_active){
                $user->update(['last_login_at' => null]);
            }
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status'  => true,
                'message' => 'Login successful',
                'user'    => $user,
                'token'   => $token
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Update authenticated user's profile
     */
    public function editProfile(Request $request)
    {
        // require authentication
        if (!$request->user()) {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthenticated.'
            ], 401);
        }

        $user = $request->user();

        $validated = $request->validate([
            'name'     => 'sometimes|required|string|max:255',
            // ignore current user's username/email when checking uniqueness
            'username' => 'sometimes|required|string|max:255|unique:users,username,' . $user->id,
            'email'    => 'sometimes|required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Profile updated successfully',
            'user'    => $user
        ]);
    }


    /**
     * Get authenticated user profile
     */
    public function profile(Request $request)
    {
        if (!$request->user()) {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthenticated.'
            ], 401);
        }

        return response()->json([
            'status' => true,
            'user'   => $request->user()
        ]);
    }

    /**
     * Logout user (revoke current token)
     */
    public function logout(Request $request)
    {
        if (!$request->user()) {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthenticated.'
            ], 401);
        }

        $request->user()->update(['is_active' => false]);
        $request->user()->update(['last_login_at' => Carbon::now('Asia/Manila')]);
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Logged out successfully'
        ]);
    }
}
