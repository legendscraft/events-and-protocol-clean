<?php

namespace App\Http\Livewire\VenueCharge;

use App\Models\EventOwnerType;
use App\Models\Venue;
use Livewire\Component;
use App\Models\EventType;
use App\Models\VenueCharge;
use Symfony\Component\Uid\Ulid;

class Create extends Component
{
        public $venue_id;
        public $venues;
        public $event_types;
        public $event_type_id;
       public $event_owner_types;
       public $event_owner_id;
       public $charges;
        public $charge_per_capacity;
        public $active;

        public function submit()
        {
            $validatedData = $this->validate([
                'venue_id' => 'required',
                'event_type_id' => 'required',
                'event_owner_id' => 'required',
                'charges' => 'required|max:255',
                'charge_per_capacity' => 'required',
                'active' => 'required',
            ]);

            $message = 'Failed to Add Venue Charge';
            $alert_class = 'alert-danger';

            if (VenueCharge::create($validatedData)) {
                $message = 'Venue Charge Successfully Added';
                $alert_class = 'alert-success';
            }

            session()->flash('message', $message);
            session()->flash('alert-class', $alert_class);

            return redirect('venueCharge');
        }

        // public function render()
        // {
        //     $this->venues = VenueType::where('active',1)->get();
        //     $VenueAreas = Create::getAllVenueAreas();
        //     return view('livewire.venue-area.create', compact('VenueAreas'));
        // }
        public function render()
        {
            $this->venues = Venue::where('active', '=', 1)->get();
            $this->event_types = EventType::where('active', '=', 1)->get();
            $this->event_owner_types = EventOwnerType::where('active', '=', 1)->get();
            $VenueCharges = Create::getAllVenueCharges();

            return view('livewire.venue-charge.create', compact('VenueCharges'));
        }


        public static function getAllVenueCharges()
        {
            $activeVenueCharges = VenueCharge::where('active', '=', 1)->count();
            $inactiveVenueCharges = VenueCharge::where('active', '=', 0)->count();
            $VenueCharges['Active_VenueAreas'] = $activeVenueCharges;
            $VenueCharges['Inactive_VenueAreas'] = $inactiveVenueCharges;

            return json_encode($VenueCharges);
        }

}
