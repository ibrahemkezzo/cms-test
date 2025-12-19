<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RolePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('view-roles');
    }

    public function view(User $user, Role $role): bool
    {
        return $user->can('view-roles');
    }

    public function create(User $user): bool
    {
        return $user->can('create-roles');
    }

    public function update(User $user, Role $role): bool
    {
        // لا يعدل super-admin، ويحتاج صلاحية تعديل أدوار
        return $user->can('edit-roles') && $role->name !== 'super-admin';
    }

    public function delete(User $user, Role $role): bool
    {
        // لا يحذف super-admin أو دور مرتبط بمستخدمين
        return $user->can('delete-roles')
            && $role->name !== 'super-admin'
            && $role->users()->count() === 0;
    }

    // public function assign(User $user): bool
    // {
    //     return $user->can('assign-roles');
    // }
}
