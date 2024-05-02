<?php

namespace App\Http\Livewire\Event;

use App\Models\Event;
use Livewire\Component;

class MyEvents extends Component
{
    public static function getAllApprovedEvents()
    {
        return Event::leftJoin('venues', 'venues.id', '=', 'events.venue')
            ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
            ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
            // Get only approved events
            ->where('approved', 1)
            ->get();
    }
    public function render()
    {
        $events = MyEvents::getAllApprovedEvents();
        return view('livewire.event.my-events' , compact('events'));
    }
}
