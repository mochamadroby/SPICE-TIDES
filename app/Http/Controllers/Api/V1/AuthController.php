<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create($request->safe()->only(['name', 'email', 'password']))->refresh();

        return $this->token($request, $user, 'Registrasi berhasil.', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            return ApiResponse::fail('Email atau password salah.', 401);
        }

        return $this->token($request, $user, 'Login berhasil.');
    }

    public function me(Request $request): JsonResponse
    {
        return ApiResponse::ok((new UserResource($request->user()))->resolve($request), 'Profil pengguna.');
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return ApiResponse::ok(null, 'Logout berhasil.');
    }

    private function token(Request $request, User $user, string $message, int $status = 200): JsonResponse
    {
        $token = $user->createToken((string) $request->input('device_name', 'web'))->plainTextToken;

        return ApiResponse::ok([
            'user' => (new UserResource($user))->resolve($request),
            'token' => $token,
            'token_type' => 'Bearer',
        ], $message, $status);
    }
}
