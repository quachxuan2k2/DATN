<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;

class RolePolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function update(User $user, Role $role): bool
    {
        return $role->slug != 'admin';
    }

    public function viewAny(User $user): bool
    {
        return $user->role->slug === 'admin';
    }

    public function delete(User $user, Role $role): bool
    {
        return $role->slug != 'admin';
    }
}
