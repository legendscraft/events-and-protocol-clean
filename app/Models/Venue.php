<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Venue extends Model
{
    use HasFactory;

    protected $fillable = [
        'venue_area_id', 'created_by', 'name', 'description', 'capacity', 'charges', 'delete_status'
    ];

    /*public function VenueArea(){
        return $this->belongsTo(VenueArea::class);
    }*/

    public function venueArea() {
        return $this->belongsTo('App\Models\VenueArea', "venue_area_id", "id");
    }
}
