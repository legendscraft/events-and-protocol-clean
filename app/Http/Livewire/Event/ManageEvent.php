<?php

namespace App\Http\Livewire\Event;

use App\Models\Event;
use App\Models\Guest;

// use http\Env\Request;
use Illuminate\Http\Request;
use Livewire\Component;
use App\Models\Facilitator;
use Illuminate\Support\Facades\DB;
use App\Models\TemporaryEventFacilitatorItem;
use Maatwebsite\Excel\Facades\Excel;
use Livewire\WithFileUploads;
use Ramsey\Uuid\Uuid;
use Symfony\Component\Uid\Ulid;


class ManageEvent extends Component
{

    use WithFileUploads;

    public $eventId, $eventUlid, $facilitators, $eventFacilitationDetails, $eventDetails, $comment = ' ', $file;
    public $selectedFacilitatorItems = [];

    protected $listeners = ['fileChanged' => 'refreshEventDetails'];


    # public $requestedUnits = [];
    public function mount($ulid)
    {
        $this->eventUlid = $ulid;
        $this->eventId = Event::where(['ulid' => $ulid, 'active' => 1])->value('id');
        if (is_null($this->eventId)) {
            return redirect()->to('/dashboard');
        }
        /*$this->event = Event::find($this->eventId);*/
        $this->eventDetails = Event::where('events.ulid', $ulid)
            ->join('departments', 'departments.id', '=', 'events.event_department')
            ->join('venue_types', 'venue_types.id', '=', 'events.venue_type')
            ->join('campuses', 'campuses.id', '=', 'venue_types.campus')
            ->join('event_sub_categories', 'event_sub_categories.id', '=', 'events.event_sub_category')
            ->join('event_categories', 'event_categories.id', '=', 'event_sub_categories.event_category_id')
            ->join('event_types', 'event_types.id', '=', 'events.event_type')
            ->join('venues', 'venues.id', '=', 'events.venue')
            ->join('users', 'users.id', '=', 'events.user_id')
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

        $this->eventFacilitationDetails = Event::where('events.ulid', $ulid)
            // ->join('event_items','event_items.event_id','=','events.id')
            ->join('event_facilitators', 'event_facilitators.event_id', '=', 'events.id')
            ->join('facilitators', 'facilitators.id', '=', 'event_facilitators.facilitator_id')
            ->join('facilitator_items', 'facilitator_items.facilitator_id', '=', 'facilitators.id')
            ->join('facilitator_item_charges', 'facilitator_item_charges.facilitator_item_id', '=', 'facilitator_items.id')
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

        if (DB::table('event_items')->where(['event_id' => $request->get('eventId'), 'facilitator_item_id' => $request->get('itemIDValue')])->exists()) {
            $updateArray = array(
                'added_by' => auth()->user()->id,
                'units' => $request->get('itemUnitsValue'),
                'charges' => str_replace(',', '', $request->get('itemChargeValue')),
            );
            if (DB::table('event_items')->where(['event_id' => $request->get('eventId'), 'facilitator_item_id' => $request->get('itemIDValue')])->update($updateArray)) {
                return response()->json(["error" => false, "message" => "Success: item updated successfully."]);
            } else {
                return response()->json(["error" => true, "message" => "Error: Could not update item."]);
            }
        }

        if (DB::table('event_items')->insert($insertArray)) {
            return response()->json(["error" => false, "message" => "Success: item added successfully."]);
        } else {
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

    public function refreshEventDetails()
    {
        $this->eventDetails = Event::where('events.ulid', $this->eventUlid)
            ->join('departments', 'departments.id', '=', 'events.event_department')
            ->join('venue_types', 'venue_types.id', '=', 'events.venue_type')
            ->join('campuses', 'campuses.id', '=', 'venue_types.campus')
            ->join('event_sub_categories', 'event_sub_categories.id', '=', 'events.event_sub_category')
            ->join('event_categories', 'event_categories.id', '=', 'event_sub_categories.event_category_id')
            ->join('event_types', 'event_types.id', '=', 'events.event_type')
            ->join('venues', 'venues.id', '=', 'events.venue')
            ->join('users', 'users.id', '=', 'events.user_id')
            ->select([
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
                DB::raw("CONCAT(users.other_names, ' ', users.last_name) AS created_by"),
            ])
            ->get();
    }

    public function downloadGuestListTemplate()
    {

        $this->refreshEventDetails();

        $filePath = base_path('public/Event guest list.xlsx');

        # dd($filePath);

        if (file_exists($filePath)) {
            return response()->download($filePath, 'Event guest list.xlsx');
        } else {
            abort(404, 'File not found');
        }

    }
    public function fileChanged()
    {
        // Refresh the event details when a file is selected
        $this->refreshEventDetails();
    }
    public function tempCommentUpdated($comment)
    {
        $this->comment = $comment;
    }

    public function tempFileUpdated($file)
    {
        $this->file = $file;
    }
    public function uploadDocument()
    {
        $this->refreshEventDetails();

        // Validate the uploaded file
        $this->validate([
            'file' => 'required|file|mimes:xlsx',
        ]);

        // Retrieve the uploaded file
        $file = $this->file;

        // Generate a ULID for the uploaded document
        $ulid = (string)Ulid::generate();

        // Save the file to a specific directory
        $filePath = $file->storeAs('guestList', $ulid . '.xlsx');

        // Read the content of the Excel file
        $excelData = Excel::toCollection([], $file)->first();

        // Retrieve the total number of attendees stated during event creation
        $totalAttendees = Event::find($this->eventId)->no_of_attendees;

        // Calculate the total number of guests in the uploaded file (excluding the header row)
        $totalGuests = $excelData->count() - 1;

        // Ensure that the total number of guests matches the total attendees
        if ($totalGuests !== $totalAttendees) {
            session()->flash('alert-class', 'alert-warning');
            session()->flash('message', 'Warning: The number of guests in the uploaded file does not match the total number of attendees stated during event creation. Please recheck the file you are uploading.');
            return;
        }

        // Process the guest list and save guests to the database
        if ($excelData->isNotEmpty()) {
            foreach ($excelData->skip(1) as $row) {
                // Iterate through each row in the Excel data, skipping the header row
                if (!empty($row[0]) && !empty($row[1]) && !empty($row[2]) && !empty($row[3]) && !empty($row[4])) {

                    // Generate a ULID for the guest
                    $guestUlid = (string)Ulid::generate();

                    // Create a new Guest model instance with data from the current row
                    $guest = new Guest([
                        'ulid' => $guestUlid,
                        'last_name' => $row[0],
                        'first_name' => $row[1],
                        'phone' => $row[2],
                        'email' => $row[3],
                        'is_vip' => strtoupper($row[4] ?? '') == 'YES',
                        'id_passport_no' => $row[5],
                        'type' => $row[6],
                        'event_id' => $this->eventId,
                        'file_path' => $filePath,
                    ]);

                    // Save the guest to the database
                    $guest->save();
                }
            }
        }

        // Flash a success message if the guest list is uploaded and processed successfully
        session()->flash('alert-class', 'alert-success');
        session()->flash('message', 'Guest list uploaded and processed successfully.');
    }
}
