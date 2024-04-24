<?php

namespace App\Http\Livewire\Event;

use Livewire\Component;

class EventApproval extends Component
{
    public function mount($ulid)
    {

    }

    public function render()
    {
        return view('livewire.event.event-approval');
    }
}
