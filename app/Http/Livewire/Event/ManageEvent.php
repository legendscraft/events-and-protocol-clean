<?php

namespace App\Http\Livewire\Event;

use App\Models\Event;
// use http\Env\Request;
use Illuminate\Http\Request;
use Livewire\Component;
use App\Models\Facilitator;
use Illuminate\Support\Facades\DB;
use App\Models\TemporaryEventFacilitatorItem;

class ManageEvent extends Component
{
    public $eventId, $eventUlid, $facilitators, $eventFacilitationDetails, $eventDetails;
    public $selectedFacilitatorItems = [];
    # public $requestedUnits = [];
    public function mount($ulid){
        $this->eventUlid = $ulid;
        $this->eventId = Event::where(['ulid' => $ulid, 'active' => 1])->value('id');
        if(is_null($this->eventId)){
            return redirect()->to('/dashboard');
        }
        /*$this->event = Event::find($this->eventId);*/
        $this->eventDetails = Event::where('events.ulid',$ulid)
            ->join('departments','departments.id','=','events.event_department')
            ->join('venue_types','venue_types.id','=','events.venue_type')
            ->join('campuses','campuses.id','=','venue_types.campus')
            ->join('event_sub_categories','event_sub_categories.id','=','events.event_sub_category')
            ->join('event_categories','event_categories.id','=','event_sub_categories.event_category_id')
            ->join('event_types','event_types.id','=','events.event_type')
            ->join('venues','venues.id','=','events.venue')
            ->join('users','users.id','=','events.user_id')
            ->select(array(
                'events.title',
                'events.start',
                'events.end',
                'events.purpose',
                'events.no_of_attendees',
                'events.vip_present',
                'events.active',
                'departments.dept_abbr',
                'departments.dept_name',
                'venue_types.name as venue_type_name',
                'campuses.name as campus_name',
                'event_sub_categories.name as event_sub_category_name',
                'event_categories.name as event_category_name',
                'event_types.name as event_type_name',
                'venues.name as venue_name',
                DB::raw("CONCAT(users.other_names,' ',users.last_name) AS created_by"),
            ))->get();
        // dd($this->eventDetails);

        // Check if the item already exists for this event
        /*$items = $thisEvent->facilitatorItems()->get();
        if ($items != null) {
            foreach($items as $item){
                $this->requestedUnits[$item->id] = $item->pivot->requested_units;
            }
        }*/
        // $this->event = Event::where('ulid',$ulid)->get();

        $this->eventFacilitationDetails = Event::where('events.ulid',$ulid)
            // ->join('event_items','event_items.event_id','=','events.id')
            ->join('event_facilitators','event_facilitators.event_id','=','events.id')
            ->join('facilitators','facilitators.id','=','event_facilitators.facilitator_id')
            ->join('facilitator_items', 'facilitator_items.facilitator_id','=','facilitators.id')
            ->join('facilitator_item_charges', 'facilitator_item_charges.facilitator_item_id','=','facilitator_items.id')
            ->select(array(
                'events.*',
                'facilitators.name',
                'facilitator_items.id as item_id',
                'facilitator_items.name as item_name',
                'facilitator_item_charges.charges as item_charge',
                'facilitator_item_charges.event_type_id as event_type_charged',
            ))->get();


        /*$this->facilitators = DB::table('event_facilitators')
            ->join('facilitators','facilitators.id','=','event_facilitators.facilitator_id')
            ->join('facilitator_items', 'facilitator_items.facilitator_id','=','facilitators.id')
            ->join('users', 'facilitators.contact_person','=','users.id')
            ->where('event_id',$this->eventId)
            ->select(array(
                'event_facilitators.*',
                'facilitators.name',
                'facilitators.email',
                'facilitator_items.id as item_id',
                'facilitator_items.name as item_name',
                'facilitator_items.units as item_units',
                DB::raw("CONCAT(other_names,' ',last_name) AS contact_person"),
            ))->get();*/
        // dd($this->facilitators);

        $this->selectedFacilitatorItems = session()->get('selectedFacilitatorItems', []);
    }

    public function addFacilitatorItemToCart(Request $request)
    {
        /*if (!in_array($request->get('itemIDValue'), $this->selectedFacilitatorItems)) {
            // Push the value to the array
            $this->selectedFacilitatorItems[] = $request->get('itemIDValue');
            // Store the updated array back in the session
            session()->put('selectedFacilitatorItems', $this->selectedFacilitatorItems);
        }
        dd(session()->get('selectedFacilitatorItems'));*/
        // dd((int) str_replace(',', '', $request->get('itemChargeValue')));
        // dd($request->get('itemUnitsValue'));
        if (!is_numeric($request->get('itemUnitsValue'))) {
            return response()->json(["error" => true, "message" => "Error: Only numeric values are allowed."]);
        }
        $insertArray = array(
            'event_id' => $request->get('eventId'),
            'facilitator_item_id' => $request->get('itemIDValue'),
            'added_by' => auth()->user()->id,
            'units' => $request->get('itemUnitsValue'),
            'charges' => str_replace(',', '', $request->get('itemChargeValue')),
        );

        if(DB::table('event_items')->where(['event_id' => $request->get('eventId'), 'facilitator_item_id' => $request->get('itemIDValue')])->exists()){
            $updateArray = array(
                'added_by' => auth()->user()->id,
                'units' => $request->get('itemUnitsValue'),
                'charges' => str_replace(',', '', $request->get('itemChargeValue')),
            );
            if(DB::table('event_items')->where(['event_id' => $request->get('eventId'), 'facilitator_item_id' => $request->get('itemIDValue')])->update($updateArray)){
                return response()->json(["error" => false, "message" => "Success: item updated successfully."]);
            }else{
                return response()->json(["error" => true, "message" => "Error: Could not update item."]);
            }
        }

        if(DB::table('event_items')->insert($insertArray)){
            return response()->json(["error" => false, "message" => "Success: item added successfully."]);
        }else{
            return response()->json(["error" => true, "message" => "Error: Could not add item to cart."]);
        }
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
