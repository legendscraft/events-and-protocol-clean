<?php

namespace App\Models;

use App\Models\VenueCharge;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EventType extends Model
{
    use HasFactory;

    protected $fillable = [
        'ulid',
        'name',
        'description',
        'active',
    ];
    public function venueCharge()
    {
        return $this->hasMany(VenueCharge::class);
    }
}
