<?php

namespace App\Http\Livewire\VenueType;

use App\Models\Campus;
use App\Models\VenueType;
use Carbon\Carbon;
use Livewire\Component;

class Edit extends Component
{
    public $venue_type;
    public $name;
    public $description;
    public $active;
    public $campuses;
    public $campus;

    public function mount($id)
    {
        $this->venue_type = VenueType::find($id);
        $this->name = $this->venue_type->name;
        $this->description = $this->venue_type->description;
        $this->active = $this->venue_type->active;
        $this->campuses = Campus::where('active',1)->get();
        $this->campus = $this->venue_type->id;
    }

    public function update()
    {
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'campus' => 'required',
            'name' => 'required|min:1|max:255',
            'description' => 'nullable',
        ]);

        if ($this->active) {
            $validatedData['active'] = 1;
        } else {
            $validatedData['active'] = 0;
        }

        $updateArray = [
            'campus' => $validatedData['campus'],
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        ];

        $findVenueType= VenueType::where('name', $validatedData['name'])->first();
        if (!is_null($findVenueType)) {
            unset($updateArray['name']);
        }

        $message = 'Failed to Update Venue Type';
        $alert_class = 'alert-danger';

        $updatedItem = VenueType::where('id', $this->venue_type->id)->update($updateArray);

        if ($updatedItem) {
            $message = 'Venue Type Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('venueType');
    }

    public function render()
    {
        $venueType = Create::getAllVenueTypes();
        $venueTypes = VenueType::all()->where('active', '=' , 1 );
        return view('livewire.venue-type.edit',compact('venueType','venueTypes'));
    }

}
