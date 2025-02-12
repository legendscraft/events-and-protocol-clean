<?php

namespace App\Models;

use App\Models\Department;
use App\Models\ApprovalLevel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Approver extends Model
{
    use HasFactory;

    protected $fillable = [
        'ulid',
        'approval_level_id',
        'user_id',
        'department_id',
        'active',
        'can_approve_own_requests',
    ];

    public function approvalLevel(): BelongsTo
    {
        return $this->belongsTo(ApprovalLevel::class, 'approval_level_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
