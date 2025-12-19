<?php

namespace App\Policies;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class ContactPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any contacts (dashboard index).
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-contact-messages');
    }

    /**
     * Determine whether the user can view the contact.
     */
    public function view(User $user, Contact $contact): bool
    {
        return $user->hasPermissionTo('view-contact-messages');
    }

    /**
     * Determine whether the user can mark the contact as read.
     */
    public function markAsRead(User $user, Contact $contact): bool
    {
        return $user->hasPermissionTo('mark-contact-as-reviewed');
    }

    /**
     * Determine whether the user can delete the contact.
     */
    public function delete(User $user, Contact $contact): bool
    {
        return $user->hasPermissionTo('delete-contact-messages');
    }
}
