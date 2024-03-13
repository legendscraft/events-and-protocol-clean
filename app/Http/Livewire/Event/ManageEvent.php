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
