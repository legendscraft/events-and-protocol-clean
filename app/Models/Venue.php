<?php

namespace App\Models;

use App\Models\VenueArea;
use App\Models\VenueCharge;
use App\Models\VenueApproval;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Venue extends Model
{
    use HasFactory;

    protected $fillable = [
        'ulid', 'name', 'description', 'venue_area', 'capacity','requires_notification','min_booking_hours', 'requires_approval', 'active', 'default_display_managed_venues', 'is_a_cafeteria',
    ];

    public function events(){
        return $this->hasMany(Event::class,'venue');
    }
    public function VenueArea(){
        return $this->belongsTo(VenueArea::class,'venue_area');
    }
    public function venueCharge()
    {
        return $this->hasMany(VenueCharge::class);
    }

    public function venueApproval()
    {
        return $this->hasMany(VenueApproval::class,'venue_id','id');
    }
    public function venueApprovals()
    {
        return $this->belongsToMany(User::class,'venue_approvers', 'venue_id', 'approver_id');
    }


}
