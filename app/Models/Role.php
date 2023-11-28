<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Zizaco\Entrust\EntrustRole;

class Role extends EntrustRole
{
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany('App\Models\Permission', 'permission_role')->withPivot(['permission_id','role_id']);
    }
}
