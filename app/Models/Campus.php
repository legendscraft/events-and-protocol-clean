<?php

namespace App\Models;

use App\Models\VenueType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Campus extends Model
{
    use HasFactory;

    protected $fillable = [
        'ulid', 'name', 'description', 'active'
    ];

    /*public function venueTypes()
    {
        return $this->hasMany(VenueType::class, 'campus');
    }*/

    public function venueTypes() {
        return $this->hasMany(VenueType::class,"campus", "id");
    }
}
