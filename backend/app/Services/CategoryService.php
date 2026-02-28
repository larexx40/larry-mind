<?php

namespace App\Services;

use App\Services\Contracts\CategoryServiceInterface;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Ramsey\Uuid\Uuid;
use App\Traits\ApiResponse;
use App\Traits\PaginationResponseTrait;
use App\Http\Resources\Api\CategoryResource;
use Illuminate\Http\JsonResponse;

class CategoryService implements CategoryServiceInterface
{
    use ApiResponse, PaginationResponseTrait;

    public function getAllCategories(array $filters = [], int $perPage = 15): JsonResponse
    {
        $query = Category::query();

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('description', 'like', '%' . $filters['search'] . '%');
            });
        }

        $query->withCount('posts')->orderBy('name');

        return $this->paginateResponse(
            CategoryResource::class,
            $query,
            'categories',
            [],
            'Categories retrieved successfully'
        );
    }

    public function getActiveCategories(): JsonResponse
    {
        $categories = Cache::remember('active_categories', 86400, function () {
            return Category::where('is_active', true)
                ->withCount('activePosts')
                ->orderBy('name')
                ->get();
        });

        return $this->successResponse($categories, 'Active categories retrieved successfully');
    }

    public function getCategoryById(string $id): JsonResponse
    {
        $category = Category::withCount('posts')->find($id);

        if (!$category) {
            return $this->errorResponse('Category not found', 404);
        }

        return $this->successResponse($category, 'Category retrieved successfully');
    }

    public function createCategory(array $data): JsonResponse
    {
        $data['id'] = Uuid::uuid4()->toString();

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $category = Category::create($data);

        Cache::flush();
        return $this->successResponse($category, 'Category created successfully');
    }

    public function updateCategory(string $id, array $data): JsonResponse
    {
        $category = Category::find($id);

        if (!$category) {
            return $this->errorResponse('Category not found', 404);
        }

        if (isset($data['name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $category->update($data);

        Cache::flush();
        return $this->successResponse($category, 'Category updated successfully');
    }

    public function deleteCategory(string $id): JsonResponse
    {
        $category = Category::find($id);

        if (!$category) {
            return $this->errorResponse(null, 'Category not found', 404);
        }

        if ($category->posts()->count() > 0) {
            return $this->errorResponse(null, 'Cannot delete category with associated posts', 400);
        }

        $category->delete();
        Cache::flush();
        return $this->successResponse(null, 'Category deleted successfully');
    }

    public function getCategoryStats(): JsonResponse
    {
        $data = [
            'total' => Category::count(),
            'active' => Category::where('is_active', true)->count(),
            'inactive' => Category::where('is_active', false)->count(),
            'with_posts' => Category::has('posts')->count(),
        ];
        return $this->successResponse($data, 'Category stats retrieved successfully');
    }
}
