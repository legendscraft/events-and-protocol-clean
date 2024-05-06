<?php

namespace App\Http\Livewire\Event;

use App\Models\Event;
use Livewire\Component;

class RequesterRequests extends Component
{

    public static function getAllApprovedEvents($userId)
    {
        return Event::leftJoin('venues', 'venues.id', '=', 'events.venue')
            ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
            ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
            // Get only approved events
            ->where('approved', 1)
            ->where('user_id',  $userId)
            ->get();
    }
    public function render()
    {
        $userId = auth()->id();
        $events = RequesterRequests::getAllApprovedEvents($userId);
        return view('livewire.event.requester-requests' , compact('events'));
    }
}
