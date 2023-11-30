<?php

namespace App\Http\Livewire\Venue;

use Carbon\Carbon;
use App\Models\Venue;
use Livewire\Component;
use App\Models\VenueArea;

class Edit extends Component
{

    public $venues;
    public $venue_area_id;
    public $name;
    public $description;
    public $charges;
    public $capacity;

    public function mount($id)
    {
        $this->venues = Venue::find($id);
        $this->venue_area_id = $this->venues->venue_area_id;
        $this->name = $this->venues->name;
        $this->description = $this->venues->description;
        $this->capacity = $this->venues->capacity;
        $this->charges = $this->venues->charges;
    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'capacity' => 'required|max:15',
            'charges' => 'required|max:15',
            'venue_area_id' => 'required|exists:venue_areas,id',
        ]);

        // No need to toggle the location property as it's handled directly in the Blade view

        $updateArray = [
            'name' => $validatedData['name'],
            'venue_area_id' => $validatedData['venue_area_id'],
            'description' => $validatedData['description'],
            'capacity' => $validatedData['capacity'],
            'charges' => $validatedData['charges'],
            'created_by' => auth()->user()->id,
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        ];

        $message = 'Failed to Update Venue';
        $alert_class = 'alert-danger';

        if (Venue::where('id', $this->venues->id)->update($updateArray)) {
            $message = 'Venue Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        return redirect('venue');
    }

    public function render()
    {
        $Venues = Create::getAllVenues();
        $venueAreas = VenueArea::all()->where('delete_status', '=' , 0 );
        return view('livewire.venue.edit',compact('Venues','venueAreas'));
    }
}
