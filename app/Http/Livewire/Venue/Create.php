<?php

namespace App\Http\Livewire\Venue;

use App\Models\Venue;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\VenueArea;
use Symfony\Component\Uid\Ulid;

class Create extends Component
{
    public $name;
    public $description;
    public $capacity;
    public $venue_area;
    public $requires_approval;
    public $requires_notification;
    public $min_booking_hours;
    public $active;

    public function mount(){
        if (!Auth::user()->hasRole('Admin') && !Auth::user()->hasRole('EventsAdmin')) {
            return redirect()->to('/dashboard');
        }
    }

    public function submit()
    {
        $validatedData = $this->validate([
            'venue_area' => 'required',
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'capacity' => 'required|max:15',
            'requires_approval' => 'required',
            'requires_notification' => 'required',
            'min_booking_hours' => 'required',
            'active' => 'required',
        ]);

        $validatedData['ulid'] = Ulid::generate();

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
        $venueAreas = VenueArea::all()->where('active', '=' , 1 );
        return view('livewire.venue.create',compact('Venues','venueAreas'));
    }

    public static function getAllVenues()
    {
        $activeVenue = Venue::where( 'active','=',1)->count();
        $inactiveVenue = Venue::where( 'active','=',0)->count();
        $Venues['Active_Venues'] = $activeVenue;
        $Venues['Inactive_Venues'] = $inactiveVenue;

        return json_encode($Venues);
    }
}


