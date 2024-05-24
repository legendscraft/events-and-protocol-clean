<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovalLevel extends Model
{
    use HasFactory;
    protected $fillable = [
        /*'ulid',
        'name',
        'description',
        'active',*/

        'ulid',
        'level',
        'position',
        'active',
        'can_upload_files',
    ];

}
