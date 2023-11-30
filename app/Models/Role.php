<?php

namespace App\Models;

use Zizaco\Entrust\EntrustRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends EntrustRole
{
    use HasFactory;
    protected $fillable = [
        'name', 'created_by', 'display_name', 'description',
    ];
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany('App\Models\Permission', 'permission_role')->withPivot(['permission_id','role_id']);
    }
}
