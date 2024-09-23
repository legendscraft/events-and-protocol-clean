<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventRequesterDepartment extends Model
{
    use HasFactory;

    protected $table = 'event_requesters_departments';

    protected $fillable = [
        'ulid',
        'user_id',
        'department_id',
        'created_by',
        'active',
    ];
}
