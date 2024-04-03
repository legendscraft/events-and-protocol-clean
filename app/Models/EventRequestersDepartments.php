<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventRequestersDepartments extends Model
{
    use HasFactory;

    protected $fillable = [
        'ulid',
        'user_id',
        'department_id',
        'created_by',
        'active',
    ];
}
