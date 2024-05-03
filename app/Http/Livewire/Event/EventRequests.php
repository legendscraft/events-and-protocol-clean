<?php

namespace App\Http\Livewire\Event;

use App\Models\Event;
use Livewire\Component;

class EventRequests extends Component
{
    public static function getAllUnapprovedEvents($userId)
    {
        return Event::leftJoin('venues', 'venues.id', '=', 'events.venue')
            ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
            ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
            // Get only unapproved events
            ->where('approved', 0)
            ->where('user_id',  $userId)
            ->get();
    }

    public function render()
    {
        $userId = auth()->id();
        $events = EventRequests::getAllUnapprovedEvents($userId);
        return view('livewire.event.event-requests', compact('events'));
    }
}

