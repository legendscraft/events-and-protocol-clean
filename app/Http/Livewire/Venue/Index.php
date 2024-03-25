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
        return Venue::leftJoin('users', 'users.id', '=', 'venues.created_by')
            // ->where('venues.delete_status', '=', 0) 
            ->get(['venues.*', 'users.other_names']);
    }
    
    public function deleteVenue($id)
    {
        $venue = Venue::find($id);
    
        if ($venue) {
            $venue->delete_status = 1;
            $venue->save();
    
            session()->flash('message', 'Venue deleted successfully');
            session()->flash('alert-class', 'alert-success');
    
        } else {
            session()->flash('message', 'Failed to delete Venue');
            session()->flash('alert-class', 'alert-danger');
        }
    }
    
}
