<?php

namespace App\Policies;

use App\Models\PostType;
use App\Models\User;

class PostTypePolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }
    public function update(User $user, PostType $postType)
    {
        return $user->role->slug == 'admin' || !$postType->is_required;
    }
    public function delete(User $user, PostType $postType)
    {
        return !$postType->is_required;
    }
}
