<?php

namespace App\Services\Contracts;

use Illuminate\Http\JsonResponse;

interface CategoryServiceInterface
{
    public function getAllCategories(array $filters = [], int $perPage = 15): JsonResponse;

    public function getActiveCategories(): JsonResponse;

    public function getCategoryById(string $id): JsonResponse;

    public function createCategory(array $data): JsonResponse;

    public function updateCategory(string $id, array $data): JsonResponse;

    public function deleteCategory(string $id): JsonResponse;

    public function getCategoryStats(): JsonResponse;
}
