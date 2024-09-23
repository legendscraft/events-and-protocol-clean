<?php

namespace App\Http\Livewire\EventType;

use App\Models\EventType;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $event_types = $this->getAllEventTypes();
        return view('livewire.event-type.index', compact('event_types'));
    }

    public static function getAllEventTypes()
    {
        return EventType::all();
    }
}
