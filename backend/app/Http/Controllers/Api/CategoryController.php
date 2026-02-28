<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\CategoryResource;
use App\Http\Resources\Api\CategoryCollection;
use App\Http\Requests\Api\Category\StoreCategoryRequest;
use App\Http\Requests\Api\Category\UpdateCategoryRequest;
use App\Services\Contracts\CategoryServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    protected CategoryServiceInterface $categoryService;

    public function __construct(CategoryServiceInterface $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['is_active', 'search']);
        $perPage = $request->get('per_page', 15);
        return $this->categoryService->getAllCategories($filters, $perPage);
    }

    public function active(): JsonResponse
    {
        return $this->categoryService->getActiveCategories();
    }

    public function show(string $id): JsonResponse
    {
        return $this->categoryService->getCategoryById($id);
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $data = $request->validated();
        return $this->categoryService->createCategory($data);
    }

    public function update(UpdateCategoryRequest $request, string $id): JsonResponse
    {
        $data = $request->validated();
        return $this->categoryService->updateCategory($id, $data);
    }

    public function destroy(string $id): JsonResponse
    {
        return $this->categoryService->deleteCategory($id);
    }

    public function stats(): JsonResponse
    {
        return $this->categoryService->getCategoryStats();
    }
}
