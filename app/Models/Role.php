<?php

namespace App\Models;

use Zizaco\Entrust\EntrustRole;

class Role extends EntrustRole
{
    public function permissions() {
        return $this->belongsToMany('App\Models\Permission', 'permission_role')->withPivot(['permission_id','role_id']);
    }
}
