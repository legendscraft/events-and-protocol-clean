<?php

namespace App\Http\Livewire\Event;

use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ManageEvent extends Component
{
    public $eventId, $facilitators, $event;
    public function mount($uuid){
            $this->eventId = Event::where('uuid',$uuid)->value('id');
            $this->event = Event::where('uuid',$uuid)->get();
            # dd($eventId);
            $this->facilitators = DB::table('event_facilitator')->where('event_id',$this->eventId)->get();
            # dd($facilitators);
    }

    public function render()
    {
        return view('livewire.event.manage-event');
    }
}
