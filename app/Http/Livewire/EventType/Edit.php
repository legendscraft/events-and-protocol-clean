<?php

namespace App\Http\Livewire\EventType;

use App\Models\EventType;
use Carbon\Carbon;
use Livewire\Component;

class Edit extends Component
{
    public $event_type;
    public $name;
    public $description;
    public $active;

    public function mount($id)
    {
        $this->event_type = EventType::find($id);
        $this->name = $this->event_type->name;
        $this->description = $this->event_type->description;
        $this->active = $this->event_type->active;
    }

    public function update()
    {
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'active' => 'required'
        ]);

        if($this->active){
            $validatedData['active'] = 1;
        }else{
            $validatedData['active'] = 0;
        }

        $updateArray = array(
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        );

        $findEventType = EventType::where('name',$validatedData['name'])->first();
        if(!is_null($findEventType)){
            unset($updateArray['name']);
        }

        $message = 'Failed to Update Event Type';
        $alert_class = 'alert-danger';
        $event_types = Create::getAllEventTypes();

        if(EventType::where('id',$this->event_type->id)->update($updateArray)){
            $message = 'Event Type Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('event-type');
    }
    public function render()
    {
        $event_types = Create::getAllEventTypes();
        return view('livewire.event-type.edit', compact('event_types'));
    }
}
