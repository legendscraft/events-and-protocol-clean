<?php

namespace App\Http\Livewire\VenueCharge;

use App\Models\EventOwnerType;
use Carbon\Carbon;
use App\Models\Venue;
use Livewire\Component;
use App\Models\EventType;
use App\Models\VenueCharge;

class Edit extends Component
{
    public $venue_charges;
    public $venues;
    public $event_types;
    public $venue_id;
    public $venue_ids;
    public $event_type;
    public $event_type_id;
    public $event_owner_types;
    public $event_owner_id;
    public $active;
    public $charges;
    public $charge_per_capacity;
    public $campuses;
    public $campus;

    public function mount($id)
    {
        $this->venue_charges = VenueCharge::find($id);
        $this->venue_id = $this->venue_charges->venue_id;
        $this->event_type_id = $this->venue_charges->event_type_id;
        $this->event_owner_id = $this->venue_charges->event_owner_id;
        $this->charges = $this->venue_charges->charges;
        $this->charge_per_capacity = $this->venue_charges->charge_per_capacity;
        $this->active = $this->venue_charges->active;
        // $this->venue_ids = Venue::where('active',1)->get();
        // $this->venue_id = $this->venue_charges->id;
        // $this->event_type = EventType::where('active',1)->get();

    }

    public function update()
    {
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'venue_id' => 'required',
            'event_type_id' => 'required',
            'event_owner_id' => 'required',
            'charges' => 'required|max:255',
            'charge_per_capacity' => 'required',
            'active' => 'required',
        ]);

        if ($this->active) {
            $validatedData['active'] = 1;
        } else {
            $validatedData['active'] = 0;
        }

        $updateArray = [
            'venue_id' => $validatedData['venue_id'],
            'event_type_id' => $validatedData['event_type_id'],
            'event_owner_id' => $validatedData['event_owner_id'],
            'charges' => $validatedData['charges'],
            'charge_per_capacity' => $validatedData['charge_per_capacity'],
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        ];

        $findVenueCharge= VenueCharge::where('charges', $validatedData['charges'])->first();
        if (!is_null($findVenueCharge)) {
            unset($updateArray['charges']);
        }

        $message = 'Failed to Update Venue Charge';
        $alert_class = 'alert-danger';

        $updatedItem = VenueCharge::where('id', $this->venue_charges->id)->update($updateArray);

        if ($updatedItem) {
            $message = 'Venue Charge Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('venueCharge');
    }

    public function render()
    {
        $this->venues = Venue::where('active', '=', 1)->get();
        $this->event_types = EventType::where('active', '=', 1)->get();
        $this->event_owner_types = EventOwnerType::where('active', '=', 1)->get();
        $VenueCharges = Create::getAllVenueCharges();

        return view('livewire.venue-charge.edit', compact('VenueCharges'));
    }

}
