<?php

namespace App\Policies;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PermissionPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('view-permissions');
    }

    public function view(User $user, Permission $permission): bool
    {
        return $user->can('view-permissions');
    }

    public function create(User $user): bool
    {
        return $user->can('create-permissions');
    }

    public function update(User $user, Permission $permission): bool
    {
        return $user->can('edit-permissions');
    }

    public function delete(User $user, Permission $permission): bool
    {
        // لا يحذف صلاحية مرتبطة بأدوار
        return $user->can('delete-permissions')
            && $permission->roles()->count() === 0;
    }

    // public function assign(User $user): bool
    // {
    //     return $user->can('assign-permissions');
    // }
}
