<?php

namespace App\Models;

use App\Models\Venue;
use App\Models\VenueType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VenueArea extends Model
{
    use HasFactory;
    protected $fillable = [
         'ulid', 'campus','name', 'description', 'venue_type', 'active', 'managed_locally',
    ];

    public function venue()
    {
        return $this->hasMany(Venue::class);
    }

    public function venueType()
    {
        return $this->belongsTo(VenueType::class);
    }
}
