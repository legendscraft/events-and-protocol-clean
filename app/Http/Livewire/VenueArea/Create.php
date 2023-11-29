<?php

namespace App\Http\Livewire\VenueArea;

use App\Models\VenueArea;
use Livewire\Component;

class Create extends Component
{
    public $name;
    public $description;
    public $location = 0; // Initialize $location to 0

    public function submit()
    {
        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255'
        ]);

        $validatedData['created_by'] = auth()->user()->id;
        $validatedData['location'] = $this->location; // Set the location value

        $message = 'Failed to Create Venue Area';
        $alert_class = 'alert-danger';

        if (VenueArea::create($validatedData)) {
            $message = 'Venue Area Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('venue-area');
    }

    public function render()
    {
        $VenueAreas = Create::getAllVenueAreas();
        return view('livewire.venue-area.create', compact('VenueAreas'));
    }

    public static function getAllVenueAreas()
    {
        $activeVenueAreas = VenueArea::where('delete_status', '=', 0)->count();
        $inactiveVenueAreas = VenueArea::where('delete_status', '=', 1)->count();
        $VenueAreas['Active_VenueAreas'] = $activeVenueAreas;
        $VenueAreas['Inactive_VenueAreas'] = $inactiveVenueAreas;

        return json_encode($VenueAreas);
    }
}
