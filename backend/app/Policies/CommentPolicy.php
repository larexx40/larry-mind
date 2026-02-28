<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Comment $comment): bool
    {
        if ($comment->status === 'approved') {
            return true;
        }

        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Comment $comment): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Comment $comment): bool
    {
        return $user->isAdmin();
    }

    public function approve(User $user, Comment $comment): bool
    {
        return $user->isAdmin();
    }

    public function reject(User $user, Comment $comment): bool
    {
        return $user->isAdmin();
    }

    public function moderate(User $user): bool
    {
        return $user->isAdmin();
    }

    public function bulkUpdate(User $user): bool
    {
        return $user->isAdmin();
    }
}
