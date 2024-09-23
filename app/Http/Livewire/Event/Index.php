<?php

namespace App\Http\Livewire\Event;

use App\Models\Event;
use Livewire\Component;

class Index extends Component
{
    public static function getAllEvents(){
        return Event::leftJoin('venues', 'venues.id', '=', 'events.venue')
                    ->select('events.*', 'venues.name as name')
                    ->get();
    }
    
    public function render()
    {
        $events = Index::getAllEvents();

        return view('livewire.event.index',compact('events'));
    }
    
}
