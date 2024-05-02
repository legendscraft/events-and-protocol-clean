<?php

namespace App\Http\Livewire\Event;

use App\Models\Event;
use Livewire\Component;

class EventRequests extends Component
{
    public static function getAllUnapprovedEvents()
    {
        return Event::leftJoin('venues', 'venues.id', '=', 'events.venue')
            ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
            ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
            // Get only unapproved events
            ->where('approved', 0)
            ->get();
    }

    public function render()
    {
        $events = EventRequests::getAllUnapprovedEvents();
        return view('livewire.event.event-requests', compact('events'));
    }
}

