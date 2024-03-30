<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Venue extends Model
{
    use HasFactory;

    protected $fillable = [
        'ulid', 'name', 'description', 'venue_area', 'capacity', 'requires_approval', 'active'
    ];

    public function VenueArea(){
        return $this->belongsTo(VenueArea::class);
    }

}
