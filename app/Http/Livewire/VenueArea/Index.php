<?php

namespace App\Http\Livewire\VenueArea;

use Livewire\Component;
use App\Models\VenueArea;

class Index extends Component
{
    public function render()
    {
        $venueAreas = $this->getAllVenueAreas();
        return view('livewire.venue-area.index',compact('venueAreas'));
    }
    public static function getAllVenueAreas()
    {
        return VenueArea::leftJoin('venue_types', 'venue_types.id', '=', 'venue_areas.venue_type')
                ->leftJoin('campuses','venue_areas.campus','=','campuses.id')
            ->get(['venue_areas.*','venue_types.name as venue_name','campuses.name as campus_name']);
    }
    // public function deleteVenueArea($id)
    // {
    //     $venueArea = VenueArea::find($id);

    //     if ($venueArea) {
    //         $venueArea->delete_status = 1;
    //         $venueArea->save();

    //         session()->flash('message', 'Venue Area deleted successfully');
    //         session()->flash('alert-class', 'alert-success');
    //     } else {
    //         session()->flash('message', 'Failed to delete Venue Area');
    //         session()->flash('alert-class', 'alert-danger');
    //     }
    // }

}
