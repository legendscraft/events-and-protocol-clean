<?php

namespace App\Http\Livewire\VenueArea;

use App\Models\Campus;
use Livewire\Component;
use App\Models\VenueArea;
use App\Models\VenueType;
use Symfony\Component\Uid\Ulid;

class Create extends Component
{
    public $venue_type;
    public $venueTypes;
    public $campus;
    public $campuses;
    public $name;
    public $description;
    public $active;

    public function submit()
    {
        $validatedData = $this->validate([
            'venue_type' => 'required',
            'campus' => 'required',
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'active' => 'required',
        ]);
        $validatedData['ulid'] = Ulid::generate();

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
        $this->venueTypes = VenueType::where('active',1)->get();
        $this->campuses = Campus::orderBy('name')->where('active',1)->get();
        // $campuses = Campus::where('active',1)->get();
        // dd($campuses);
        $VenueAreas = Create::getAllVenueAreas();
        return view('livewire.venue-area.create', compact('VenueAreas'));
    }

    public static function getAllVenueAreas()
    {
        $activeVenueAreas = VenueArea::where('active', '=', 1)->count();
        $inactiveVenueAreas = VenueArea::where('active', '=', 0)->count();
        $VenueAreas['Active_VenueAreas'] = $activeVenueAreas;
        $VenueAreas['Inactive_VenueAreas'] = $inactiveVenueAreas;

        return json_encode($VenueAreas);
    }
}
