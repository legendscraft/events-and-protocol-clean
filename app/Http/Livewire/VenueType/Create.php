<?php

namespace App\Http\Livewire\VenueType;

use App\Models\Campus;
use Livewire\Component;
use App\Models\VenueType;
use Symfony\Component\Uid\Ulid;

class Create extends Component
{
    public $campuses;
    public $campus;
    public $name;
    public $description;
    public $active;
    public function submit()
    {
        $validatedData = $this->validate([
            'campus' => 'required',
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'active' => 'required',
        ]);
        
        $validatedData['ulid'] = Ulid::generate();

        $message = 'Failed to Create Campus';
        $alert_class = 'alert-danger';

        if(VenueType::create($validatedData)){
            $message = 'Venue Type Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('venueType');
    }
    public function render()
    {
        $this->campuses = Campus::where('active',0)->get();
        $venueType = Create::getAllVenueTypes();
        $venueTypes = VenueType::all()->where('active', '=' , 0 );
        return view('livewire.venue-type.create',compact('venueType','venueTypes'));
    }

    public static function getAllVenueTypes()
    {
        $activeVenueType = VenueType::where('active', '=', 1)->count();
        $inactiveVenueType = VenueType::where('active', '=', 0)->count();
        $venueType['Active_VenueType'] = $activeVenueType;
        $venueType['Inactive_VenueType'] = $inactiveVenueType;
    
        return json_encode($venueType);
    }

}
