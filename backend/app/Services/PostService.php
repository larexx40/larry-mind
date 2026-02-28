<?php

namespace App\Services;

use App\Services\Contracts\PostServiceInterface;
use App\Models\Post;
use App\Helpers\ImageHelper;
use App\Traits\ApiResponse;
use App\Traits\PaginationResponseTrait;
use App\Http\Resources\Api\PostResource;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Ramsey\Uuid\Uuid;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class PostService implements PostServiceInterface
{
    use ApiResponse, PaginationResponseTrait;

    protected ImageManager $imageManager;

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    public function getAllPosts(array $filters = [], int $perPage = 15): JsonResponse
    {
        $query = Post::with(['category', 'author']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['featured'])) {
            $query->where('is_featured', $filters['featured']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('content', 'LIKE', "%{$search}%")
                    ->orWhere('excerpt', 'LIKE', "%{$search}%");
            });
        }

        $query->orderBy('published_at', 'desc');

        return $this->paginateResponse(
            PostResource::class,
            $query,
            'posts',
            [],
            'Posts retrieved successfully'
        );
    }

    public function getPostById(string $id): JsonResponse
    {
        $post = Post::with(['category', 'author', 'comments' => function ($query) {
            $query->where('status', 'approved')->whereNull('parent_id');
        }])->find($id);

        if (!$post) {
            return $this->errorResponse(
                [
                    'code' => 'NOT_FOUND',
                    'message' => 'Post not found',
                ],
                'Post not found',
                Response::HTTP_NOT_FOUND,
            );
        }

        return $this->successResponse($post, 'Post retrieved successfully');
    }

    public function getPostBySlug(string $slug): JsonResponse
    {
        $post = Post::with(['category', 'author', 'comments' => function ($query) {
            $query->where('status', 'approved')->whereNull('parent_id');
        }])->where('slug', $slug)->first();

        if (!$post) {
            return $this->errorResponse(
                [
                    'code' => 'NOT_FOUND',
                    'message' => 'Post not found',
                ],
                'Post not found',
                Response::HTTP_NOT_FOUND,
            );
        }

        return $this->successResponse($post, 'Post retrieved successfully');
    }

    public function createPost(array $data): JsonResponse
    {
        $data['id'] = Uuid::uuid4()->toString();

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if (isset($data['featured_image']) && $data['featured_image']) {
            $data['featured_image'] = ImageHelper::handleImageUrl($data['featured_image']);
        }

        if (isset($data['status']) && $data['status'] === 'published' && !isset($data['published_at'])) {
            $data['published_at'] = now();
        }

        $post = Post::create($data);

        Cache::flush();

        return $this->successResponse($post, 'Post created successfully');
    }

    public function updatePost(string $id, array $data): JsonResponse
    {
        $post = Post::find($id);

        if (!$post) {
            return $this->errorResponse(
                [
                    'code' => 'NOT_FOUND',
                    'message' => 'Post not found',
                ],
                'Post not found',
                Response::HTTP_NOT_FOUND,
            );
        }

        if (isset($data['title']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if (isset($data['featured_image']) && $data['featured_image']) {
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }

            $data['featured_image'] = ImageHelper::handleImageUrl($data['featured_image']);
        }

        if (isset($data['status'])) {
            if ($data['status'] === 'published' && $post->status !== 'published') {
                $data['published_at'] = now();
            } elseif ($data['status'] === 'draft') {
                $data['published_at'] = null;
            }
        }

        $post->update($data);
        Cache::flush();
        return $this->successResponse($post, 'Post updated successfully');
    }

    public function deletePost(string $id): JsonResponse
    {
        $post = Post::find($id);

        if (!$post) {
            return $this->errorResponse(
                [
                    'code' => 'NOT_FOUND',
                    'message' => 'Post not found',
                ],
                'Post not found',
                Response::HTTP_NOT_FOUND,
            );
        }

        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        $post->delete();
        Cache::flush();
        return $this->successResponse(null, 'Post deleted successfully');
    }

    public function publishPost(string $id): JsonResponse
    {
        $post = Post::find($id);

        if (!$post) {
            return $this->errorResponse(
                [
                    'code' => 'NOT_FOUND',
                    'message' => 'Post not found',
                ],
                'Post not found',
                Response::HTTP_NOT_FOUND,
            );
        }

        $post->update([
            'status' => 'published',
            'published_at' => now()
        ]);

        Cache::flush();
        return $this->successResponse($post, 'Post published successfully');
    }

    public function unpublishPost(string $id): JsonResponse
    {
        $post = Post::find($id);

        if (!$post) {
            return $this->errorResponse(
                [
                    'code' => 'NOT_FOUND',
                    'message' => 'Post not found',
                ],
                'Post not found',
                Response::HTTP_NOT_FOUND,
            );
        }

        $post->update([
            'status' => 'draft',
            'published_at' => null
        ]);

        Cache::flush();
        return $this->successResponse($post, 'Post unpublished successfully');
    }

    public function toggleFeatured(string $id): JsonResponse
    {
        $post = Post::find($id);

        if (!$post) {
            return $this->errorResponse(
                [
                    'code' => 'NOT_FOUND',
                    'message' => 'Post not found',
                ],
                'Post not found',
                Response::HTTP_NOT_FOUND,
            );
        }

        $post->update([
            'is_featured' => !$post->is_featured
        ]);

        Cache::flush();
        return $this->successResponse($post, 'Post featured status toggled successfully');
    }

    public function getFeaturedPosts(int $limit = 5): JsonResponse
    {
        $posts = Cache::remember("featured_posts_{$limit}", 3600, function () use ($limit) {
            return Post::with(['category', 'author'])
                ->published()
                ->featured()
                ->orderBy('published_at', 'desc')
                ->limit($limit)
                ->get();
        });

        return $this->successResponse($posts, 'Featured posts retrieved successfully');
    }

    public function getPostsByCategory(string $categoryId, int $perPage = 15): JsonResponse
    {
        $query = Post::with(['category', 'author'])
            ->published()
            ->byCategory($categoryId)
            ->orderBy('published_at', 'desc');

        return $this->paginateResponse(
            PostResource::class,
            $query,
            'posts',
            [],
            'Posts by categoryretrieved successfully'
        );
    }

    public function incrementViews(string $id): JsonResponse
    {
        $post = Post::find($id);

        if (!$post) {
            return $this->errorResponse(
                [
                    'code' => 'NOT_FOUND',
                    'message' => 'Post not found',
                ],
                'Post not found',
                Response::HTTP_NOT_FOUND,
            );
        }

        $post->increment('views');
        return $this->successResponse(['views' => $post->views], 'Post views incremented successfully');
    }

    public function uploadFeaturedImage($image): JsonResponse
    {
        $filename = 'posts/' . uniqid() . '.' . $image->getClientOriginalExtension();

        $image = $this->imageManager->read($image->getPathname());

        $image->resize(1200, 800, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        $image->toJpeg(85)->save(storage_path('app/public/' . $filename));
        // For uploaded files, return just the filename (url() will handle it)
        return $this->successResponse(['filename' => $filename], 'Image uploaded successfully');
    }
}
