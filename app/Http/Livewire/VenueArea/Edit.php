<?php

namespace App\Http\Livewire\VenueArea;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\VenueArea;

class Edit extends Component
{
    public $venue_areas;
    public $name;
    public $description;
    public $location;
    public $status;

    public function mount($id)
    {
        $this->venue_areas = VenueArea::find($id);
        $this->name = $this->venue_areas->name;
        $this->description = $this->venue_areas->description;
        $this->location = $this->venue_areas->location;
    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
        ]);

        // No need to toggle the location property as it's handled directly in the Blade view

        $updateArray = [
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'location' => $this->location,
            'created_by' => auth()->user()->id,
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
        $VenueAreas = Edit::getAllVenueAreas();
        return view('livewire.venue-area.edit', compact('VenueAreas'));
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
