<?php

namespace App\Policies;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class PermissionPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('view-permissions');
    }

    public function view(User $user, Permission $permission)
    {
        if (!$user->can('view-permissions')) {
            return Response::deny(__('You do not have permission to view permissions.'));
        }

        return true;
    }

    public function create(User $user): bool
    {
        return $user->can('create-permissions');
    }

    public function update(User $user, Permission $permission): bool
    {
        return $user->can('edit-permissions');
    }

    public function delete(User $user, Permission $permission)
    {
        // لا يحذف صلاحية مرتبطة بأدوار
        if (!$user->can('delete-permissions')) {
            return false; // Standard 403 for no permission
        }

        // Check if permission is assigned to any roles
        if ($permission->roles()->count() > 0) {
            // Return custom response instead of bool (best practice: Custom error handling)
            return back()->with('message', [
            'type'    => 'success',
            'content' => __('Cannot delete permission assigned to roles.'),
        ]);;
        }

        return true;
    }

    // public function assign(User $user): bool
    // {
    //     return $user->can('assign-permissions');
    // }
}
