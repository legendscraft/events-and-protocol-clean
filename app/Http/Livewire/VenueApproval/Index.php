<?php

namespace App\Http\Livewire\VenueApproval;

use Carbon\Carbon;
use App\Models\Venue;
use Livewire\Component;
use App\Models\VenueApproval;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    public function render()
    {
        $venueApprovers = Index::getAllVenueApprover();

        return view('livewire.venue-approval.index',compact('venueApprovers'));
    }
    public static function getAllVenueApprover()
    {
        $venueApprovers = Venue::where('requires_approval', '=', 1)->has('events')->with('events')->get();
        foreach ($venueApprovers as $venue) {
            $approval = VenueApproval::where('venue_id', $venue->id)->first();
            if ($approval) {
                $venue->approved = ($approval->active == 1) ? true : false;
                $venue->approved_by = ($approval->active == 1) ? $approval->approver_id : null;
            } else {
                $venue->approved = false;
                $venue->approved_by = null;
            }
        }
    
        return $venueApprovers;
    }
    // public static function getAllVenueApprover()
    // {
    //     $venueApprovers = Venue::where('requires_approval', '=', 1)->get();
    
    //     foreach ($venueApprovers as $venue) {
    //         // Retrieve events associated with the current venue
    //         $events = Event::where('venue', $venue->id)->get();
    
    //         // Check if events exist for the venue
    //         if ($events->isNotEmpty()) {
    //             // Add events to the venue object
    //             $venue->events = $events;
    //         } else {
    //             // If no events found, remove the venue from the collection
    //             $venueApprovers = $venueApprovers->reject(function ($item) use ($venue) {
    //                 return $item->id === $venue->id;
    //             });
    //         }
    
    //         $approval = VenueApproval::where('venue_id', $venue->id)->first();
    //         if ($approval) {
    //             $venue->approved = ($approval->active == 1) ? true : false;
    //             $venue->approved_by = ($approval->active == 1) ? $approval->approver_id : null;
    //         } else {
    //             $venue->approved = false;
    //             $venue->approved_by = null;
    //         }
    //     }
    
    //     return $venueApprovers;
    // }
    
    public function venueApproval($id, $approved = false) {
        $venue = Venue::find($id);

        if ($venue != null) {
            $venue->venueApprovals()->syncWithPivotValues([auth()->id()], ['active' => $approved]);
        }
    }
}
