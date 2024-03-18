<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacilitatorItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'active',
        'description',
        'created_by',
        'facilitator_id',
        'units',
        'created_at',
        'updated_at',
    ];

    public function facilitator()
    {
        return $this->belongsTo('App\Models\Facilitator', "facilitator_id", "id");
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User', "created_by", "id");
    }
    // public function events()
    // {
    //     return $this->belongsToMany(Event::class, 'temporary_event_facilitator_items', 'facilitator_item_id', 'event_id')
    //                 ->withPivot('requested_units');
    // }
}
