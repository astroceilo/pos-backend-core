<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use ApiResponse;

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials)) {
            return $this->error('Invalid credentials.', ['email' => ['The provided credentials are incorrect.']], 401);
        }

        $user = Auth::user();

        $user->tokens()->delete();

        $token = $user->createToken('desktop')->plainTextToken;

        return $this->success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => new UserResource($user),
        ], 'Authenticated successfully.');
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user && $token = $user->currentAccessToken()) {
            $user->tokens()->where('id', $token->id)->delete();
        }

        return $this->success([], 'Logged out successfully.');
    }

    public function me(Request $request)
    {
        return $this->success(new UserResource($request->user()), 'User profile retrieved successfully.');
    }
}
