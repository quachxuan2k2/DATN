<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function viewAny(User $user): bool
    {
        return $user->role->slug === 'admin';
    }

    public function delete(User $user, User $deletedUser): bool
    {
        return $user->role->slug === 'admin' && $deletedUser->role->slug !== 'admin';
    }
}
