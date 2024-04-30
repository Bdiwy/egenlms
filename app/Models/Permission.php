<?php

namespace App\Models;

use Laratrust\Models\LaratrustPermission;

class Permission extends LaratrustPermission
{
    public $guarded = [];

    public function options() {
        return $this->hasMany(Permission::class, 'section_id');
    }
}
