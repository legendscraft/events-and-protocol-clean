<?php

namespace App\Models;

use App\Models\Campus;
use App\Models\VenueArea;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VenueType extends Model
{
    use HasFactory;
    protected $fillable = [
        'campus','ulid', 'name', 'description', 'active'
    ];

    /*public function campus()
    {
        return $this->belongsTo(Campus::class;
    }*/

    public function campus() {

        return $this->belongsTo(Campus::class, "campus", "id");
    }

    public function venueArea()
    {
        return $this->hasMany(VenueArea::class);
    }
}
