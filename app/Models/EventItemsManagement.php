<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventItemsManagement extends Model
{
    use HasFactory;
    protected $fillable = [
        'event_ulid',
        'facilitator_item_id',
        'action',
        'actioned_by',
        'actioned_by',
        'comment',
    ];
}
