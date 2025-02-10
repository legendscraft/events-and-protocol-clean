<?php

namespace App\Models;

use App\Models\VenueApproval;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Zizaco\Entrust\Traits\EntrustUserTrait;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, EntrustUserTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    /* protected $fillable = [
        'name',
        'email',
        'password',
    ]; */
    protected $guarded=['id'];


    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function departments(): BelongsToMany
    {
        return $this->belongsToMany('App\Models\Department', 'user_department')->withPivot(['user_id','department_id']);
        # return $this->belongsToMany('App\Models\Role', 'role_user')->withPivot(['user_id','role_id']);
    }
    public function venueApproval()
    {
        return $this->hasMany(VenueApproval::class,'approver_id','id');
    }
    public function facilitatorApproval()
    {
        return $this->hasMany(FacilitatorApproval::class,'approver_id','id');
    }
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    public function approver(): HasMany
    {
        return $this->hasMany(Approver::class);
    }

    public function facilitators(): BelongsToMany
    {
       return $this->belongsToMany(Facilitator::class, 'facilitator_approvers', 'approver_id', 'facilitator_id')->withPivot('active');
    }
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function approvalLevel(): BelongsToMany
    {
        return $this->belongsToMany(ApprovalLevel::class, 'approvers',  'user_id', 'approval_level_id')
            ->withPivot('active', 'department_id')
            ->withTimestamps();
    }

}
