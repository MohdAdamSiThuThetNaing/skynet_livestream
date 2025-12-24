<?php

namespace App\Models;

use Laratrust\Models\LaratrustRole;

class Role extends LaratrustRole
{
    const ADMIN = 1;
    const NORMAL = 2;

    public $guarded = [];

    public function pluckPermissions()
    {
        return $this->permissions()->pluck('name','id')->toArray();
    }
}
