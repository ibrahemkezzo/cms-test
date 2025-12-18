<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;

class ArticlePolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {

    }

        public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-articles');
    }

    public function view(User $user, Article $article): bool
    {
        return $user->hasPermissionTo('view-articles');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-articles');
    }

    public function update(User $user, Article $article): bool
    {
        return $user->hasPermissionTo('update-articles') && $article->user_id === $user->id;
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->hasPermissionTo('delete-articles') && $article->user_id === $user->id;
    }

    public function togglePublish(User $user, Article $article): bool
    {
        return $user->hasPermissionTo('publish-articles');
    }

}
