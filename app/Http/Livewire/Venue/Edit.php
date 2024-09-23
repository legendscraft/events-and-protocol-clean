<?php

namespace App\Http\Livewire\Venue;

use Carbon\Carbon;
use App\Models\Venue;
use Livewire\Component;
use App\Models\VenueArea;

class Edit extends Component
{

    public $venues;
    public $venueAreas;
    public $venue_area;
    public $name;
    public $description;
    public $capacity;
    public $requires_approval;
    public $requires_notification;
    public $min_booking_hours;
    public $active;


    public function mount($id)
    {
        $this->venues = Venue::find($id);
        $this->venue_area = $this->venues->venue_area;
        $this->name = $this->venues->name;
        $this->description = $this->venues->description;
        $this->capacity = $this->venues->capacity;
        $this->active = $this->venues->active;
        $this->requires_approval = $this->venues->requires_approval;
        $this->requires_notification = $this->venues->requires_notification;
        $this->min_booking_hours = $this->venues->min_booking_hours;
        $this->venueAreas = VenueArea::Where('active',1)->get();
    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'capacity' => 'required|max:15',
            'requires_approval' => 'required|max:15',
            'requires_notification' => 'required',
            'min_booking_hours' => 'required',
            'venue_area' => 'required',
            'active' => 'required',
        ]);

        // No need to toggle the location property as it's handled directly in the Blade view

        $updateArray = [
            'name' => $validatedData['name'],
            'venue_area' => $validatedData['venue_area'],
            'description' => $validatedData['description'],
            'capacity' => $validatedData['capacity'],
            'requires_approval' => $validatedData['requires_approval'],
            'requires_notification' => $validatedData['requires_notification'],
            'min_booking_hours' => $validatedData['min_booking_hours'],
            'active' => $validatedData['active'],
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
        $venueAreas = VenueArea::all()->where('active', '=' , 1 );
        return view('livewire.venue.edit',compact('Venues','venueAreas'));
    }
}
