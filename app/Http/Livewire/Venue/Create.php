<?php

namespace App\Http\Livewire\Venue;

use App\Models\Venue;
use Livewire\Component;
use App\Models\VenueArea;

class Create extends Component
{
    public $name;
    public $description;
    public $capacity;
    public $charges;
    public $venue_area_id;
    public function submit()
    {
        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'capacity' => 'required|max:15',
            'charges' => 'required|max:15',
            'venue_area_id' => 'required|exists:venue_areas,id',
        ]);

        $validatedData['created_by'] = auth()->user()->id;

        $message = 'Failed to Create Department';
        $alert_class = 'alert-danger';

        if(Venue::create($validatedData)){
            $message = 'Venue Created Successfully';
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
        return view('livewire.venue.create',compact('Venues','venueAreas'));
    }

    public static function getAllVenues()
    {
        $activeVenue = Venue::where( 'delete_status','=',0)->count();
        $inactiveVenue = Venue::where( 'delete_status','=',1)->count();
        $Venues['Active_Venues'] = $activeVenue;
        $Venues['Inactive_Venues'] = $inactiveVenue;

        return json_encode($Venues);
    }
}


