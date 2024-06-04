<?php

namespace App\Http\Livewire\VenueArea;

use App\Models\Campus;
use Carbon\Carbon;
use Livewire\Component;
use App\Models\VenueArea;
use App\Models\VenueType;

class Edit extends Component
{
    public $venueTypes;
    public $venue_type;
    public $venue_areas;
    public $campus;
    public $campuses;
    public $name;
    public $description;
    public $active;
    public $status;

    public function mount($id)
    {
        $this->venue_areas = VenueArea::find($id);
        $this->name = $this->venue_areas->name;
        $this->campus = $this->venue_areas->campus;
        $this->description = $this->venue_areas->description;
        // $this->venueTypes = VenueType::Where('active',1)->get();
        $this->venue_type = $this->venue_areas->venue_type;
        $this->active = $this->venue_areas->active;
    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'campus' => 'required',
            'venue_type' => 'required',
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
        ]);

        if ($this->active) {
            $validatedData['active'] = 1;
        } else {
            $validatedData['active'] = 0;
        }

        $updateArray = [
            'campus' => $validatedData['campus'],
            'venue_type' => $validatedData['venue_type'],
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'active' => $this->active,
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        ];

        $message = 'Failed to Update Venue Area';
        $alert_class = 'alert-danger';

        if (VenueArea::where('id', $this->venue_areas->id)->update($updateArray)) {
            $message = 'Venue Area Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        return redirect('venue-area');
    }

    public function render()
    {
        $VenueAreas = Create::getAllVenueAreas();
        $this->venueTypes = VenueType::all()->where('active', '=' , 1);
        $this->campuses = Campus::all()->where('active', '=' , 1);

        return view('livewire.venue-area.edit', compact('VenueAreas'));
    }

}
