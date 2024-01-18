<?php

namespace App\Models;

use App\Models\Venue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VenueArea extends Model
{
    use HasFactory;
    protected $fillable = [
        'created_by', 'name', 'description', 'location', 'delete_status'
    ];

    public function venue()
    {
        return $this->hasMany(Venue::class);
    }
}
