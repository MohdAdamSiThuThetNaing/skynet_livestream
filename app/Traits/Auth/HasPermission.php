<?php

namespace App\Traits\Auth;

use App\Exceptions\PermissionDoesNotExist;
use App\Models\Permission;
use App\Models\Role;

trait HasPermission
{
    public function hasPermissionTo($permission): bool
    {
        if (!is_string($permission) && $permission instanceof Permission) {
            throw new PermissionDoesNotExist;
        }

        if ($this->roles()->where('name', 'admin')->exists()) {
            return true;
        }

        foreach ($this->roles as $role) {
            if ($role instanceof Role) {
                return $role->permissions()->where('name', $permission)->exists();
            }
        }

        return false;
    }
}
