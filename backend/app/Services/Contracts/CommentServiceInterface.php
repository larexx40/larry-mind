<?php

namespace App\Services\Contracts;

use Illuminate\Http\JsonResponse;

interface CommentServiceInterface
{
    public function getAllComments(array $filters = [], int $perPage = 15): JsonResponse;

    public function getCommentsByPost(string $postId, string $status = 'approved'): JsonResponse;

    public function getCommentById(string $id): JsonResponse;

    public function createComment(array $data): JsonResponse;

    public function updateComment(string $id, array $data): JsonResponse;

    public function deleteComment(string $id): JsonResponse;

    public function approveComment(string $id): JsonResponse;

    public function rejectComment(string $id): JsonResponse;

    public function bulkUpdateStatus(array $ids, string $status): JsonResponse;

    public function getCommentStats(): JsonResponse;
}
