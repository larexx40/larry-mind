<?php

namespace App\Services\Contracts;

use Illuminate\Http\JsonResponse;

interface AuthServiceInterface
{
    public function login(array $credentials): JsonResponse;
    public function register(array $userData): JsonResponse;
    public function logout(): JsonResponse;
    public function refreshToken(): JsonResponse;
    public function getCurrentUser(): JsonResponse;
}
