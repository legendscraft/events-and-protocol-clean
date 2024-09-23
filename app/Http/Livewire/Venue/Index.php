<?php

namespace App\Http\Livewire\Venue;

use App\Models\Venue;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $venues = Index::getAllVenues();
        return view('livewire.venue.index',compact('venues'));
    }
    public static function getAllVenues()
    {
        return Venue::leftJoin('venue_areas', 'venue_areas.id', '=', 'venues.venue_area')
            // ->where('venues.delete_status', '=', 0) 
            ->get(['venues.*', 'venue_areas.name as v_area_name']);
    }
    
    // public function deleteVenue($id)
    // {
    //     $venue = Venue::find($id);
    
    //     if ($venue) {
    //         $venue->delete_status = 1;
    //         $venue->save();
    
    //         session()->flash('message', 'Venue deleted successfully');
    //         session()->flash('alert-class', 'alert-success');
    
    //     } else {
    //         session()->flash('message', 'Failed to delete Venue');
    //         session()->flash('alert-class', 'alert-danger');
    //     }
    // }
    
}
