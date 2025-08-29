<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;

use App\Models\Menu\Menu;
use App\Models\Post;
use App\Models\PostType;
use App\Policies\MediaPolicy;
use App\Policies\MenuPolicy;
use App\Policies\PostPolicy;
use App\Policies\PostTypePolicy;
use App\Policies\RolePolicy;
use App\Policies\UserPolicy;
use Awcodes\Curator\Models\Media;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Role::class => RolePolicy::class,
        Post::class => PostPolicy::class,
        PostType::class => PostTypePolicy::class,
        Menu::class => MenuPolicy::class,
        Media::class => MediaPolicy::class
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}
