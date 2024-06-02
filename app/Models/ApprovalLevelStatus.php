<?php

namespace App\Models;

use App\Models\ApprovalLevel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApprovalLevelStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'ulid',
        'status',
        'approval_level_id',
        'is_green_light',
        'active',
    ];

    public function approvalLevels(): HasMany
    {
        return $this->hasMany(ApprovalLevel::class);
    }

}
