<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovalLevel extends Model
{
    use HasFactory;
    protected $fillable = [
        'ulid',
        'level',
        'position',
        'active',
        'can_upload_files',
        'is_facilitator_approver',
        'is_requester_confirmation',
    ];

}
