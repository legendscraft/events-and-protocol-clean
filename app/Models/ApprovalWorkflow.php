<?php

namespace App\Models;

use App\Models\Event;
use App\Models\ApprovalLevelStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApprovalWorkflow extends Model
{
    protected $guarded = ['id'];

    protected $fillable = [
        'ulid',
        'approver_id',
        'approval_level_status_id',
        'request_ulid',
        'approval_level_id',
        'action_by',
        'description',
        'approved',
        'action_by',
    ];

    public function approvalLevelStatus(): HasMany
    {
        return $this->hasMany(ApprovalLevelStatus::class,'approval_level_status_id');
    }
    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'request_ulid');
    }
    public function approvalLevels(): HasMany
    {
        return $this->hasMany(ApprovalLevel::class,'approval_level_id');
    }

    public function approvers(): HasMany
    {
        return $this->hasMany(Approver::class,'approver_id');
    }
}
