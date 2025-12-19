<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('view-users');
    }

    public function view(User $user, User $model): bool
    {
        // يشوف نفسه أو لو عنده صلاحية عرض المستخدمين
        return $user->id === $model->id || $user->can('view-users');
    }

    public function create(User $user): bool
    {
        return $user->can('create-users');
    }

    public function update(User $user, User $model): bool
    {
        // يعدل نفسه أو لو عنده صلاحية تعديل مستخدمين
        return $user->id === $model->id || $user->can('edit-users');
    }

    public function delete(User $user, User $model): bool
    {
        // لا يحذف نفسه أو super-admin، ويحتاج صلاحية حذف مستخدمين
        return $user->can('delete-users')
            && $user->id !== $model->id
            && !$model->hasRole('super-admin');
    }
}
