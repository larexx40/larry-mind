<?php

namespace App\Services;

use App\Services\Contracts\AuthServiceInterface;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class AuthService implements AuthServiceInterface
{
    use ApiResponse;

    public function login(array $credentials): JsonResponse
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return $this->errorResponse(
                ['email' => ['The provided credentials are incorrect.']],
                'The provided credentials are incorrect.',
                Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }

        if (!$user->isAdmin()) {
            return $this->errorResponse(
                null,
                'Access denied. Admin access required.',
                Response::HTTP_FORBIDDEN
            );
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return $this->successResponse([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Login successful');
    }

    public function register(array $userData): JsonResponse
    {
        $userData['password'] = Hash::make($userData['password']);
        $userData['role'] = 'admin';

        $user = User::create($userData);
        $token = $user->createToken('api-token')->plainTextToken;

        return $this->successResponse([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Registration successful', Response::HTTP_CREATED);
    }

    public function logout(): JsonResponse
    {
        $user = Auth::user();
        if ($user) {
            $user->tokens()->delete();
        }

        return $this->successResponse(null, 'Logout successful');
    }

    public function refreshToken(): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return $this->errorResponse(
                null,
                'User not authenticated.',
                Response::HTTP_UNAUTHORIZED
            );
        }

        $user->tokens()->delete();
        $token = $user->createToken('api-token')->plainTextToken;

        return $this->successResponse([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Token refreshed successfully');
    }

    public function getCurrentUser(): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return $this->errorResponse(
                null,
                'User not authenticated.',
                Response::HTTP_UNAUTHORIZED
            );
        }

        return $this->successResponse($user, 'User data retrieved successfully');
    }
}
