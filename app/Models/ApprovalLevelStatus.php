<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovalLevelStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'ulid',
        'status',
        'approval_level_id',
        'active',
    ];

}
