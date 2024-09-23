<?php

namespace App\Http\Livewire\VenueCharge;

use App\Models\VenueCharge;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $venueCharges = $this->getAllVenueCharge();

        return view('livewire.venue-charge.index',compact('venueCharges'));
    }

    public static function getAllVenueCharge()
    {
        return VenueCharge::select('venue_charges.*', 'event_types.name as event_type_name',  'event_owner_types.name as event_owner_types_name','venues.name as venue_name')
            ->join('event_types', 'venue_charges.event_type_id', '=', 'event_types.id')
            ->join('event_owner_types', 'venue_charges.event_owner_id', '=', 'event_owner_types.id')
            ->join('venues', 'venue_charges.venue_id', '=', 'venues.id')
            ->get();
    }

}
