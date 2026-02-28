<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Post\StorePostRequest;
use App\Http\Resources\Api\PostResource;
use App\Http\Resources\Api\PostCollection;
use App\Http\Requests\Api\Post\UpdatePostRequest;
use App\Http\Requests\Api\Post\UploadFeaturedImageRequest;
use App\Services\Contracts\PostServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;

class PostController extends Controller
{
    use ApiResponse;
    protected PostServiceInterface $postService;

    public function __construct(PostServiceInterface $postService)
    {
        $this->postService = $postService;
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'category_id', 'featured', 'search']);
        $perPage = $request->get('per_page', 15);

        return $this->postService->getAllPosts($filters, $perPage);
    }

    public function show(string $id): JsonResponse
    {
        return $this->postService->getPostById($id);
    }

    public function showBySlug(string $slug): JsonResponse
    {
        return $this->postService->getPostBySlug($slug);
    }

    public function featured(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 5);
        return $this->postService->getFeaturedPosts($limit);
    }

    public function byCategory(string $categoryId, Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        return $this->postService->getPostsByCategory($categoryId, $perPage);
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        $data = $request->validated();
        return $this->postService->createPost($data);
    }

    public function update(UpdatePostRequest $request, string $id): JsonResponse
    {
        $data = $request->validated();
        return $this->postService->updatePost($id, $data);
    }

    public function destroy(string $id): JsonResponse
    {
        return $this->postService->deletePost($id);
    }

    public function publish(string $id): JsonResponse
    {
        return $this->postService->publishPost($id);
    }

    public function unpublish(string $id): JsonResponse
    {
        return $this->postService->unpublishPost($id);
    }

    public function toggleFeatured(string $id): JsonResponse
    {
        return $this->postService->toggleFeatured($id);
    }

    public function uploadFeaturedImage(UploadFeaturedImageRequest $request): JsonResponse
    {
        $image = $request->validated()['image'];
        return $this->postService->uploadFeaturedImage($image);
    }
}
