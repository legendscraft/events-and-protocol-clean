<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ApprovalLevel extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable = [
        'ulid',
        'level',
        'slug',
        'position',
        'active',
        'can_upload_files',
        'is_facilitator_approver',
        'is_requester_confirmation',
        'is_admin_approver',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'approvers', 'approval_level_id', 'user_id');
    }

}
