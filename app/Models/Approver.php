<?php

namespace App\Models;

use App\Models\ApprovalLevel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Approver extends Model
{
    use HasFactory;

    protected $fillable = [
        'ulid',
        'approval_level_id',
        'user_id',
        'active',
    ];

    public function approvalLevels(): HasMany
    {
        return $this->hasMany(ApprovalLevel::class);
    }
    
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
