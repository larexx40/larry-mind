<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Contracts\CommentServiceInterface;
use App\Http\Resources\Api\CommentResource;
use App\Http\Requests\Api\Comment\StoreCommentRequest;
use App\Http\Requests\Api\Comment\UpdateCommentRequest;
use App\Http\Requests\Api\Comment\BulkUpdateCommentRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    protected CommentServiceInterface $commentService;

    public function __construct(CommentServiceInterface $commentService)
    {
        $this->commentService = $commentService;
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'post_id', 'search']);
        $perPage = $request->get('per_page', 15);
        return $this->commentService->getAllComments($filters, $perPage);
    }

    public function pending(Request $request): JsonResponse
    {
        $filters = ['status' => 'pending'];
        $perPage = $request->get('per_page', 15);
        return $this->commentService->getAllComments($filters, $perPage);
    }

    public function show(string $id): JsonResponse
    {
        return $this->commentService->getCommentById($id);
    }

    public function byPost(string $postId, Request $request): JsonResponse
    {
        $status = $request->get('status', 'approved');
        return $this->commentService->getCommentsByPost($postId, $status);
    }

    public function store(StoreCommentRequest $request): JsonResponse
    {
        $validated = $request->validated();
        return $this->commentService->createComment($validated);
    }

    public function update(UpdateCommentRequest $request, string $id): JsonResponse
    {
        $validated = $request->validated();
        return $this->commentService->updateComment($id, $validated);
    }

    public function destroy(string $id): JsonResponse
    {
        return $this->commentService->deleteComment($id);
    }

    public function approve(string $id): JsonResponse
    {
        return $this->commentService->approveComment($id);
    }

    public function reject(string $id): JsonResponse
    {
        return $this->commentService->rejectComment($id);
    }

    public function bulkUpdate(BulkUpdateCommentRequest $request): JsonResponse
    {
        $validated = $request->validated();
        return $this->commentService->bulkUpdateStatus($validated['ids'], $validated['status']);
    }

    public function stats(): JsonResponse
    {
        return $this->commentService->getCommentStats();
    }
}
