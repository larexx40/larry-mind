<?php

namespace App\Services\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

interface PostServiceInterface
{
    public function getAllPosts(array $filters = [], int $perPage = 15): JsonResponse;

    public function getPostById(string $id): JsonResponse;

    public function getPostBySlug(string $slug): JsonResponse;

    public function createPost(array $data): JsonResponse;

    public function updatePost(string $id, array $data): JsonResponse;

    public function deletePost(string $id): JsonResponse;

    public function publishPost(string $id): JsonResponse;

    public function unpublishPost(string $id): JsonResponse;

    public function toggleFeatured(string $id): JsonResponse;

    public function getFeaturedPosts(int $limit = 5): JsonResponse;

    public function getPostsByCategory(string $categoryId, int $perPage = 15): JsonResponse;

    public function incrementViews(string $id): JsonResponse;

    public function uploadFeaturedImage($image): JsonResponse;
}
