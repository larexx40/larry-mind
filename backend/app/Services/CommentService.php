<?php

namespace App\Services;

use App\Services\Contracts\CommentServiceInterface;
use App\Models\Comment;
use Illuminate\Support\Facades\Cache;
use Ramsey\Uuid\Uuid;
use App\Traits\ApiResponse;
use App\Traits\PaginationResponseTrait;
use App\Http\Resources\Api\CommentResource;
use Illuminate\Http\JsonResponse;

class CommentService implements CommentServiceInterface
{
    use ApiResponse, PaginationResponseTrait;

    public function getAllComments(array $filters = [], int $perPage = 15): JsonResponse
    {
        $query = Comment::query();

        if (isset($filters['post_id'])) {
            $query->where('post_id', $filters['post_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('content', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('name', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('email', 'like', '%' . $filters['search'] . '%');
            });
        }

        $query->with(['post', 'parent', 'replies'])
            ->latest();

        return $this->paginateResponse(
            CommentResource::class,
            $query,
            'comments',
            [],
            'Comments retrieved successfully',
        );
    }

    public function getCommentsByPost(string $postId, string $status = 'approved'): JsonResponse
    {
        $comments = Comment::with(['replies' => function ($query) use ($status) {
            $query->where('status', $status);
        }])
            ->where('post_id', $postId)
            ->where('status', $status)
            ->whereNull('parent_id')
            ->orderBy('created_at', 'desc')
            ->get();
        return $this->successResponse($comments, "Comments fetched successfully", 200);
    }

    public function getCommentById(string $id): JsonResponse
    {
        $comment = Comment::with(['post', 'parent', 'replies'])->find($id);

        if (!$comment) {
            return $this->errorResponse(null, "Comment with id not found", 404);
        }

        return $this->successResponse($comment, "Comment fetched successfully", 200);
    }

    public function createComment(array $data): JsonResponse
    {
        $data['id'] = Uuid::uuid4()->toString();
        $data['ip_address'] = request()->ip();
        $data['user_agent'] = request()->userAgent();

        $comment = Comment::create($data);
        Cache::flush();

        return $this->successResponse($comment, "Comment created successfully", 201);
    }

    public function updateComment(string $id, array $data): JsonResponse
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return $this->errorResponse(null, "Comment with id not found", 404);
        }

        $comment->update($data);

        Cache::flush();

        return $this->successResponse($comment, "Comment updated successfully", 200);;
    }

    public function deleteComment(string $id): JsonResponse
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return $this->errorResponse(null, "Comment with id not found", 404);
        }

        $comment->delete();

        Cache::flush();

        return $this->successResponse(null, "Comment deleted successfully", 200);
    }

    public function approveComment(string $id): JsonResponse
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return $this->errorResponse(null, "Comment with id not found", 404);
        }

        $comment->update(['status' => 'approved']);

        Cache::flush();

        return $this->successResponse($comment, "Comment approved successfully", 200);
    }

    public function rejectComment(string $id): JsonResponse
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return $this->errorResponse(null, "Comment with id not found", 404);
        }

        $comment->update(['status' => 'rejected']);

        Cache::flush();

        return $this->successResponse($comment, "Comment rejected successfully", 200);
    }

    public function bulkUpdateStatus(array $ids, string $status): JsonResponse
    {
        $updated = Comment::whereIn('id', $ids)->update(['status' => $status]);

        Cache::flush();
        return $this->successResponse($updated, "Comments updated to {$status} successfully", 200);
    }

    public function getCommentStats(): JsonResponse
    {
        $stats = [
            'total' => Comment::count(),
            'approved' => Comment::where('status', 'approved')->count(),
            'pending' => Comment::where('status', 'pending')->count(),
            'rejected' => Comment::where('status', 'rejected')->count(),
            'this_month' => Comment::whereMonth('created_at', now()->month)->count(),
        ];

        return $this->successResponse($stats, "Comment statistics retrieved successfully", 200);
    }
}
