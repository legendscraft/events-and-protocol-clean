<?php

namespace App\Http\Livewire\Event;

use App\Models\Event;
use Livewire\Component;
use App\Models\Facilitator;
use Illuminate\Support\Facades\DB;
use App\Models\TemporaryEventFacilitatorItem;

class ManageEvent extends Component
{
    public $eventId, $facilitators, $event;
    public $requestedUnits = [];
    public function mount($uuid){
            $this->eventId = Event::where('uuid',$uuid)->value('id');
            $thisEvent = Event::find($this->eventId);

        // Check if the item already exists for this event
            $items = $thisEvent->facilitatorItems()->get();
            if ($items != null) {
                foreach($items as $item){
                    $this->requestedUnits[$item->id] = $item->pivot->requested_units;
                }
            }
            $this->event = Event::where('uuid',$uuid)->get();
            $this->facilitators = DB::table('event_facilitator')
                ->join('facilitators','facilitators.id','=','event_facilitator.facilitator_id')
                ->join('facilitator_items', 'facilitator_items.facilitator_id','=','facilitators.id')
                ->join('users', 'facilitators.contact_person','=','users.id')
                ->where('event_id',$this->eventId)
                ->select(array(
                    'event_facilitator.*',
                    'facilitators.name',
                    'facilitators.email',
                    'facilitator_items.id as item_id',
                    'facilitator_items.name as item_name',
                    'facilitator_items.units as item_units',
                    DB::raw("CONCAT(other_names,' ',last_name) AS contact_person"),
                ))->get();
            # dd($this->facilitators);
    }

    public function storeFacilitatorItems($itemId)
    {
        $validatedData = $this->validate([
            "requestedUnits.$itemId" => 'required|numeric|min:0',
        ]);

        $thisEvent = Event::find($this->eventId);
        $existingItem = $thisEvent->facilitatorItems()->where('facilitator_item_id', $itemId)->first();

        $message = 'Failed to store the requested units';
        $alert_class = 'alert-danger';
        if ($existingItem) {
            $existingItem->pivot->update(['requested_units' => intval($validatedData["requestedUnits"][$itemId])]);
            $message = 'Facilitator item with requested units has been successfully updated.';
            $alert_class = 'alert-success';
        } else {
            $thisEvent->facilitatorItems()->attach($itemId, ['requested_units' => intval($validatedData["requestedUnits"][$itemId])]);
            $message = 'Facilitator item with requested units has been successfully stored.';
            $alert_class = 'alert-success';
        }
        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        $this->emit('facilitatorItemStored');
    }

    public function submitData()
    {
        $temporaryItems = DB::table('temporary_event_facilitator_items')->where('event_id', $this->eventId)->get();
    
        foreach ($temporaryItems as $item) {
            DB::table('event_facilitator_items')->insert([
                'event_id' => $item->event_id,
                'facilitator_item_id' => $item->facilitator_item_id,
                'requested_units' => $item->requested_units,
                'created_at' => now(), 
                'updated_at' => now()  
            ]);
        }
    
        DB::table('temporary_event_facilitator_items')->where('event_id', $this->eventId)->delete();
    
        // Optionally, you can provide a success message
        session()->flash('alert-class', 'alert-success');
        session()->flash('message', 'Event Created Successfully.');
    
        return redirect()->route('event-details');
    }
    

    
    public function render()
    {
        return view('livewire.event.manage-event');
    }

    public function downloadGuestListTemplate()
    {
        $filePath = base_path('public/guest_list.xlsx');

        # dd($filePath);

        if (file_exists($filePath)) {
            return response()->download($filePath, 'guest_list.xlsx');
        } else {
            abort(404, 'File not found');
        }
    }
}
