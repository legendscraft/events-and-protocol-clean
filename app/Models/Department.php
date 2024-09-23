<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'dept_name', 'dept_abbr', 'created_by',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_department')->withPivot(['user_id','department_id']);
        # return $this->belongsToMany('App\Models\Role', 'role_user')->withPivot(['user_id','role_id']);
    }
    public function manageApprovals()
    {
        return $this->hasMany(Approver::class); // Adjust the related model and relationship as necessary
    }
}
