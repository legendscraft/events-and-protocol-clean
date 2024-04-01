<?php

namespace App\Models;

use App\Models\VenueArea;
use App\Models\VenueCharge;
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
    public function venueCharge()
    {
        return $this->hasMany(VenueCharge::class);
    }

}
