<?php

namespace App\Http\Livewire\Event;

use App\Models\EventCategory;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Event;
use App\Models\Guest;
use App\Models\Venue;
use Ramsey\Uuid\Uuid;
use Livewire\Component;
use App\Models\Department;
// use http\Env\Request;
use App\Models\EventGuest;
use App\Models\FileUpload;
use App\Models\Facilitator;
use Illuminate\Http\Request;
use App\Models\ApprovalLevel;
use Livewire\WithFileUploads;
use App\Models\FacilitatorItem;
use Symfony\Component\Uid\Ulid;
use App\Models\ApprovalWorkflow;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use App\Mail\ApprovalNotifications;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use App\Traits\NotificationForApprovals;
use Illuminate\Support\Facades\Response;
use Illuminate\Database\Eloquent\Builder;
use App\Models\TemporaryEventFacilitatorItem;


class ManageEvent extends Component
{

    use WithFileUploads;
    use NotificationForApprovals;

    public $eventId, $eventUlid, $eventCategoryId,$fileName,$comment,$eventDetails,$eventTypeAndVenue,$eventVenueCharges,$eventFacilitationDetails,$eventItemTotals,$file, $filePath, $registration_charges, $categoryCharges = [], $categories, $selectedCategories = [], $blendedCategoryId,  $hasRegistrationFees, $eventCharges;
    public $selectedFacilitatorItems = [];


    protected $listeners = ['refresh' => '$refresh'];

    # public $requestedUnits = [];
    public function mount($ulid)
    {
        $this->eventUlid = $ulid;
        $this->eventId = Event::where(['ulid' => $ulid, 'active' => 1])->value('id');
        if (is_null($this->eventId)) {
            return redirect()->to('/dashboard');
        }

        $event = Event::find($this->eventId);
        $this->eventCategoryId = $event->event_category;
        $this->hasRegistrationFees = $event->has_registration_fees;
        $this->blendedCategoryId = EventCategory::where('name', 'Blended Events')->value('id');
        $this->categories = EventCategory::all();

        // Load previously selected categories and their charges
        $selectedCategories = DB::table('event_category_event')
            ->where('event_id', $this->eventId)
            ->get(['event_category_id', 'registration_charge']);

        foreach ($selectedCategories as $category) {
            $this->selectedCategories[] = $category->event_category_id;
            $this->categoryCharges[$category->event_category_id] = $category->registration_charge;
        }

        // If the event is not in the blended category, load the registration charges
        if ($this->eventCategoryId != $this->blendedCategoryId) {
            $this->registration_charges = DB::table('event_category_event')
                ->where('event_id', $this->eventId)
                ->where('event_category_id', $this->eventCategoryId)
                ->value('registration_charge');
        }
        // Retrieve the file uploads for the current event
        $fileUploads = FileUpload::where('event_id', $this->eventId)->get();

        // Initialize an empty array to store filenames
        $fileNames = [];
        $comments = [];

        // Retrieve filenames and comments from file uploads
        foreach ($fileUploads as $fileUpload) {
            $fileNames[] = basename($fileUpload->file_path);
            $comments[] = $fileUpload->comment;
        }

        // Set the fileName and comment properties
        $this->fileName = $fileNames;
        $this->comment = implode(', ', $comments);

        $this->eventDetails = Event::where('events.ulid', $ulid)
            ->join('departments', 'departments.id', '=', 'events.event_department')
            ->join('venue_types', 'venue_types.id', '=', 'events.venue_type')
            ->join('campuses', 'campuses.id', '=', 'venue_types.campus')
            ->join('event_sub_categories', 'event_sub_categories.id', '=', 'events.event_sub_category')
            ->join('event_categories', 'event_categories.id', '=', 'event_sub_categories.event_category_id')
            ->join('event_types', 'event_types.id', '=', 'events.event_type')
            ->join('venues', 'venues.id', '=', 'events.venue')
            ->join('venue_areas', 'venue_areas.id', '=', 'venues.venue_area')
            # ->leftJoin('venue_charges', 'venue_charges.venue_id', '=', 'venues.id')
            ->join('users', 'users.id', '=', 'events.user_id')
            ->select(array(
                'events.title',
                'events.start',
                'events.end',
                'events.purpose',
                'events.no_of_attendees',
                'events.vip_present',
                'events.active',
                'events.created_at',
                'departments.dept_abbr',
                'departments.dept_name',
                'venue_types.name as venue_type_name',
                # 'venue_charges.charges as charges',
                'campuses.name as campus_name',
                'event_sub_categories.name as event_sub_category_name',
                'event_categories.name as event_category_name',
                'event_types.name as event_type_name',
                'venues.name as venue_name',
                'venue_areas.name as venue_area_name',
                DB::raw("CONCAT(users.other_names,' ',users.last_name) AS created_by"),
            ))->get();
        // dd($this->eventDetails);

        $this->eventTypeAndVenue = Event::where('events.ulid', $ulid)->select(array('venue', 'event_type'))->get()->toArray();

        $venues = array_column($this->eventTypeAndVenue, 'venue');
        $eventTypes = array_column($this->eventTypeAndVenue, 'event_type');

        $this->eventVenueCharges = DB::table('venue_charges')
            ->whereIn('venue_id', $venues)
            ->whereIn('event_type_id', $eventTypes)
            ->value('charges');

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
                'facilitator_items.description as item_description',
                'facilitator_item_charges.charges as item_charge',
                'facilitator_item_charges.event_type_id as event_type_charged',
            ))->get();

        $this->eventItemTotals = Event::where('events.ulid', $ulid)
            ->join('event_items','event_items.event_id','=','events.id')
            // ->join('events', 'events.id', '=', 'event_items.event_id')
            ->join('facilitator_items','facilitator_items.id','=','event_items.facilitator_item_id')
            ->join('facilitators','facilitators.id','=','facilitator_items.facilitator_id')
            ->join('facilitator_item_charges','facilitator_item_charges.facilitator_item_id','=','facilitator_items.id')
            ->select(array(
                'facilitator_items.id as item_id',
                'facilitators.name as name',
                'facilitator_items.name as item_name',
                'event_items.units as units',
                'facilitator_item_charges.charges as charges',

            ))->get();

        $this->selectedFacilitatorItems = DB::table('event_items')->where('event_items.event_id', $this->eventId)
            ->join('users', 'users.id', '=', 'event_items.added_by')
            ->join('facilitator_items', 'facilitator_items.id', '=', 'event_items.facilitator_item_id')
            ->join('facilitators', 'facilitators.id', '=', 'facilitator_items.facilitator_id')
            ->select(array(
                'event_items.*',
                'facilitators.name as facilitator_name',
                'facilitator_items.name as item_name',
                DB::raw("CONCAT(users.other_names,' ',users.last_name) AS created_by"),
            ))->get();

    }

    public function addFacilitatorItemToCart(Request $request)
    {

        if (!is_numeric($request->get('itemUnitsValue'))) {
            return response()->json(["error" => true, "message" => "Error: Only numeric values are allowed."]);
        }
        $insertArray = array(
            'event_id' => $request->get('eventId'),
            'facilitator_item_id' => $request->get('itemIDValue'),
            'added_by' => auth()->user()->id,
            'units' => $request->get('itemUnitsValue'),
            'charges' => str_replace(',', '', $request->get('itemChargeValue')),
            'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
            'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
        );

        if (DB::table('event_items')->where(['event_id' => $request->get('eventId'), 'facilitator_item_id' => $request->get('itemIDValue')])->exists()) {
            $updateArray = array(
                'added_by' => auth()->user()->id,
                'units' => $request->get('itemUnitsValue'),
                'charges' => str_replace(',', '', $request->get('itemChargeValue')),
                'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
            );
            if (DB::table('event_items')->where(['event_id' => $request->get('eventId'), 'facilitator_item_id' => $request->get('itemIDValue')])->update($updateArray)) {
                return response()->json(["error" => false, "message" => "Success: Item updated successfully."]);
            } else {
                return response()->json(["error" => true, "message" => "Error: Could not update item."]);
            }
        }

        if (DB::table('event_items')->insert($insertArray)) {
            return response()->json(["error" => false, "message" => "Success: Item added successfully."]);
        } else {
            return response()->json(["error" => true, "message" => "Error: Could not add item to cart."]);
        }
    }
    public function removeCartItem(Request $request)
    {
        $itemId = $request->get('itemId');
        try {
            // Check if the cart item exists
            $deleted = DB::table('event_items')
                ->where(['id' => $itemId])
                ->delete();

            if ($deleted) {
                return response()->json(["error" => false, "message" => "Success: item removed from cart."]);
            } else {
                return response()->json(["error" => true, "message" => "Oops! Could not remove item from cart."]);
            }
        } catch (\Exception $e) {
            return response()->json(["error" => true, "message" => "Error: " . $e->getMessage()]);
        }
    }



    public function getCartItems(Request $request){

        $this->selectedFacilitatorItems = DB::table('event_items')->where('event_items.event_id', $request->get('eventId'))
            ->join('users', 'users.id', '=', 'event_items.added_by')
            ->join('facilitator_items', 'facilitator_items.id', '=', 'event_items.facilitator_item_id')
            ->join('facilitators', 'facilitators.id', '=', 'facilitator_items.facilitator_id')
            ->select(array(
                'event_items.*',
                'facilitators.name as facilitator_name',
                'facilitator_items.name as item_name',
                DB::raw("CONCAT(users.other_names,' ',users.last_name) AS created_by"),
            ))->get();

        $cartItems = json_encode($this->selectedFacilitatorItems);

        return response()->json(["error" => false, "message" => $cartItems]);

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

        session()->forget('comment');
        session()->forget('file');

        return redirect()->route('event-details');

    }


    public function render()
    {
        $eventCategories = EventCategory::all();
        return view('livewire.event.manage-event', [
            'eventCategories' => $eventCategories,
            'eventCategoryId' => $this->eventCategoryId,
            'blendedCategoryId' => $this->blendedCategoryId,
            'hasRegistrationFees' => $this->hasRegistrationFees,
            'eventCharges' => $this->eventCharges,
        ]);
    }

    public function submitCharges()
    {
        if ($this->eventCategoryId == $this->blendedCategoryId) {
            // Validate input for multiple charges
            $this->validate([
                'selectedCategories' => 'required|array',
                'categoryCharges.*' => 'required|numeric',
            ]);

            // Fetch all existing charges from the database for this event
            $existingCharges = DB::table('event_category_event')
                ->where('event_id', $this->eventId)
                ->pluck('registration_charge', 'event_category_id')
                ->toArray();

            // Update or insert the charges for selected categories
            foreach ($this->selectedCategories as $categoryId) {
                DB::table('event_category_event')->updateOrInsert(
                    [
                        'event_id' => $this->eventId,
                        'event_category_id' => $categoryId
                    ],
                    [
                        'registration_charge' => $this->categoryCharges[$categoryId],
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                );
            }

            // Remove charges for unselected categories
            $unselectedCategories = array_diff(array_keys($existingCharges), $this->selectedCategories);
            if (!empty($unselectedCategories)) {
                DB::table('event_category_event')
                    ->where('event_id', $this->eventId)
                    ->whereIn('event_category_id', $unselectedCategories)
                    ->delete();
            }
        } else {
            // Validate single charge input
            $this->validate([
                'registration_charges' => 'required|numeric',
            ]);

            DB::table('event_category_event')->updateOrInsert(
                [
                    'event_id' => $this->eventId,
                    'event_category_id' => $this->eventCategoryId
                ],
                [
                    'registration_charge' => $this->registration_charges,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }

        // Success message
        session()->flash('success', 'Charges submitted successfully.');
    }

    public function removeCategory($categoryId)
    {
        Log::info('Removing category', [
            'event_id' => $this->eventId,
            'category_id' => $categoryId,
            'selectedCategories' => $this->selectedCategories,
            'categoryCharges' => $this->categoryCharges
        ]);

        // Validate the category ID
        if (in_array($categoryId, $this->selectedCategories)) {
            // Remove the category from the selected categories array
            $this->selectedCategories = array_diff($this->selectedCategories, [$categoryId]);

            // Remove the category charge
            unset($this->categoryCharges[$categoryId]);

            // Update the database
            DB::table('event_category_event')
                ->where('event_id', $this->eventId)
                ->where('event_category_id', $categoryId)
                ->delete();

            Log::info('Category removed successfully', [
                'event_id' => $this->eventId,
                'category_id' => $categoryId
            ]);
        } else {
            Log::warning('Attempted to remove non-selected category', [
                'event_id' => $this->eventId,
                'category_id' => $categoryId,
                'selectedCategories' => $this->selectedCategories
            ]);
        }
    }

    public function downloadGuestListTemplate()
    {


        $filePath = base_path('public/Event guest list.xlsx');

        # dd($filePath);

        if (file_exists($filePath)) {
            return response()->download($filePath, 'Event guest list.xlsx');
        } else {
            abort(404, 'File not found');
        }

    }

    public function updatedFile()
    {
        // Set the fileName property when the file is updated
        if ($this->file instanceof UploadedFile) {
            $this->fileName = $this->file->getClientOriginalName();
        }
    }

    public function confirmClearFile()
    {
        // Clear the file and reset the properties
        $this->file = null;
        $this->fileName = null;
        $this->filePath = null;

        // Delete associated records in the event_guests table for the particular event
        EventGuest::where('event_id', $this->eventId)->delete();
        FileUpload::where('event_id', $this->eventId)->delete();

        // Forget the session variables
        session()->forget('fileName');

        // Dispatch browser event and refresh the component
        $this->dispatchBrowserEvent('clear-file');
        // $this->emitSelf('refresh');
        $this->reset('file');
    }


    public function uploadDocument()
    {
        // Check if a file has already been uploaded for the event
        $existingUpload = FileUpload::where('event_id', $this->eventId)->first();
        if ($existingUpload) {
            session()->flash('alert-class', 'alert-warning');
            session()->flash('message', 'A file has already been uploaded for this event.');
            return;
        }

        // Validate the uploaded file
        $this->validate([
            'file' => 'required|file|mimes:xlsx',
            'eventId' => 'required|exists:events,id',
            'comment' => 'required',
        ]);

        // Retrieve the uploaded file
        $file = $this->file;

        // Get the original file name
        $originalFileName = $file->getClientOriginalName();

        // Save the file to a specific directory with the original filename
        $filePath = $file->storeAs('guestList', $originalFileName);

        // Check if the file path is not empty
        if (!$filePath) {
            session()->flash('alert-class', 'alert-danger');
            session()->flash('message', 'Failed to store the file.');
            return;
        }

        // Create a new file upload record
        $fileUpload = new FileUpload([
            'event_id' => $this->eventId,
            'created_by' => Auth::user()->id,
            'comment' => $this->comment,
            'file_path' => $filePath,
        ]);
        $fileUpload->save();

        // Get the filename from the path
        $this->fileName = basename($originalFileName);

        // Read the content of the Excel file
        $excelData = Excel::toCollection([], $file)->first();

        // Check if Excel data is empty or null
        if (!$excelData || $excelData->isEmpty()) {
            session()->flash('alert-class', 'alert-warning');
            session()->flash('message', 'Warning: Uploaded file is empty.');
            return;
        }

        // Get the header row (first row)
        $headerRow = $excelData->shift()->toArray();

        // Process the guest list and save guests to the database
        $guestCount = 0;
        foreach ($excelData as $row) {
            // Increment guest count
            $guestCount++;

            // Validate required fields for each guest
            $requiredFields = ['Last Name', 'First Name', 'Phone', 'Email', 'IS VIP? (Yes/No)', 'Id/Passport Number'];
            foreach ($requiredFields as $index => $field) {
                if (empty($row[$index])) {
                    session()->flash('alert-class', 'alert-warning');
                    session()->flash('message', 'Warning: Required fields are missing in the uploaded file.');
                    return;
                }
            }

            $existingGuest = EventGuest::where('email', $row[3])->where('event_id', $this->eventId)->first();

            if ($existingGuest) {
                session()->flash('alert-class', 'alert-success');
                session()->flash('message', 'Guest List was successfully uploaded!');
                return;
            }

            $guest = new EventGuest([
                'ulid' => Ulid::generate(),
                'last_name' => $row[0],
                'first_name' => $row[1],
                'phone' => $row[2],
                'email' => $row[3],
                'is_vip' => strtoupper($row[4]) == 'YES',
                'id_passport_no' => $row[5],
                'type' => strtoupper($row[6]),
                'event_id' => $this->eventId,
                // 'file_path' => $filePath,
                'via_fileupload' => true,
            ]);
            // $guest->comment = $this->comment;
            $guest->save();
        }

        // Flash a success message if the guest list is uploaded successfully
        session()->flash('alert-class', 'alert-success');
        session()->flash('message', 'Guest list uploaded successfully.');

        // Store the file name in the session
        session()->put('fileName', $this->fileName);
        $this->emit('refreshComponent');
    }


    public function handleRequestAndNotify()
    {
        if ($this->hasRegistrationFees) {
            if ($this->eventCategoryId != $this->blendedCategoryId) {
                // Check if registration charges for non-blended event is set
                if (!isset($this->registration_charges)) {
                    session()->flash('error', 'Please enter the registration charges for the event.');
                    return;
                }
            } else {
                // Check if charges for selected categories are set for blended event
                foreach ($this->selectedCategories as $categoryId) {
                    if (!isset($this->categoryCharges[$categoryId])) {
                        session()->flash('error', 'Please enter the charges for all selected categories.');
                        return;
                    }
                }
            }
        }

        $ulid = $this->eventUlid;

        // Call requestApprovalRequisition method
        $this->requestApprovalRequisition($ulid);

        // Call requestForApprovers method
        $this->requestForApprovers();

        session()->flash('success', 'Event submitted for approval successfully.');
    }


    public function requestForApprovers()
    {
        // Find Event
        $event = Event::find($this->eventId);

        if (!$event) {
            Log::error("Event not found with ID: $this->eventId");
            return redirect()->back()->with('error', 'Event not found.');
        }

//        Log::info("Requesting approvers for event: $event->title");
//        $data = [
//            'event_name' => $event->title,
//            'name' => User::find($event->user_id)->other_names . ' ' . User::find($event->user_id)->last_name,
//            'url' => route('event-approval', ['ulid' => $event->ulid]),
//            'event_details' => [
//                'title' => $event->title,
//                'start' => Carbon::parse($event->start)->format('l, F j, Y g:i A'),
//                'end' => Carbon::parse($event->end)->format('l, F j, Y g:i A'),
//                'purpose' => $event->purpose,
//                'no_of_attendees' => $event->no_of_attendees,
//                'vip_present' => $event->vip_present,
//                'venue_name' => Venue::find($event->venue)->name,
//            ],
//        ];

        // Send email to the event creator
        $creator = User::find($event->user_id);
        Log::info("Sent approval notification to event creator: {$creator->email}");

        return redirect()->route('event-approval', ['ulid' => $event->ulid]);
    }

    public function requestApprovalRequisition($ulid)
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $canBeSubmitted = 0;

        // Check if the event request does not exist at all in the approval workflow
        if (!ApprovalWorkflow::where('request_ulid', $ulid)->exists()) {
            $canBeSubmitted = 1;
        }

        // Check if the event request has been declined/rejected (at any level) and also didn't get fully approved across all levels, and accepted by the requester
        if (ApprovalWorkflow::where(['request_ulid' => $ulid, 'approved' => 0])->exists() && Event::where(['ulid' => $ulid, 'approved' => 0])->exists()) {
            $canBeSubmitted = 1;
        }

        if ($canBeSubmitted) {
            // Allow new submissions
            $approvalRequisition = [
                'request_ulid' => $ulid,
                'requested_by' => auth()->user()->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
            DB::table('event_request_approval_requisitions')->insert($approvalRequisition);
            return redirect()->route('event-approval', ['ulid' => $ulid]);
        } else {
            Log::warning('This request was already submitted for approval');
            return redirect()->back()->with('warning', 'This request was already submitted for approval');
        }
    }

    public function deleteEventRequest()
    {
        Event::find($this->eventId)->delete();
        session()->flash('message', 'Event request deleted successfully.');
        return redirect()->route('dashboard');
    }

}
