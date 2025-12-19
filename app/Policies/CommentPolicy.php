<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any comments (dashboard index).
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-comments'); // Assumes Spatie Permissions or similar; adjust if using custom roles
    }

    /**
     * Determine whether the user can view the comment.
     */
    public function view(User $user, Comment $comment): bool
    {
        return $user->hasPermissionTo('view-comments');
    }

    /**
     * Determine whether the user can approve the comment.
     */
    public function approve(User $user, Comment $comment): bool
    {
        return $user->hasPermissionTo('approve-comments');
    }

    /**
     * Determine whether the user can reject the comment.
     */
    public function reject(User $user, Comment $comment): bool
    {
        return $user->hasPermissionTo('reject-comments');
    }

    /**
     * Determine whether the user can delete the comment.
     */
    public function delete(User $user, Comment $comment): bool
    {
        return $user->hasPermissionTo('delete-comments');
    }
}
