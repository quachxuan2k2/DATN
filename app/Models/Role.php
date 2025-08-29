<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'roles_permissions');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function givePermissionsTo(array $permissions): static
    {
        $permissions = $this->getAllPermissions($permissions);
        if ($permissions === null) {
            return $this;
        }

        $this->permissions()->saveMany($permissions);

        return $this;
    }

    public function refreshPermissions(array $permissions): static
    {
        $this->permissions()->detach();
        return $this->givePermissionsTo($permissions);
    }

    protected function getAllPermissions(array $permissions)
    {
        return Permission::whereIn('id', $permissions)->get();
    }

}
