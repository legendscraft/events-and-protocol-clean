<?php

namespace App\Models;

use Zizaco\Entrust\EntrustPermission;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends EntrustPermission
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'name',
        'display_name',
        'description',

    ];
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany('App\Models\Role', 'permission_role')->withPivot(['permission_id','role_id']);
    }
}
