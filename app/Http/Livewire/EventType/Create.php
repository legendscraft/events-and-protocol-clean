<?php

namespace App\Http\Livewire\EventType;

use App\Models\EventType;
use Illuminate\Support\Str;
use Livewire\Component;

class Create extends Component
{
    public $name;
    public $description;
    public $active;

    public function submit()
    {
        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
        ]);

        $validatedData['ulid'] = (string) Str::ulid();

        $message = 'Failed to Create Event Type';
        $alert_class = 'alert-danger';

        if(EventType::create($validatedData)){
            $message = 'Event Type Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('event-type');
    }
    public function render()
    {
        $event_types = Create::getAllEventTypes();
        return view('livewire.event-type.create', compact('event_types'));
    }

    public static function getAllEventTypes()
    {
        $activeEventTypes = EventType::where( 'active','=',1)->count();
        $inactiveEventTypes = EventType::where( 'active','=',0)->count();
        $event_types['Active_EventTypes'] = $activeEventTypes;
        $event_types['Inactive_EventTypes'] = $inactiveEventTypes;

        return json_encode($event_types);
    }
}
