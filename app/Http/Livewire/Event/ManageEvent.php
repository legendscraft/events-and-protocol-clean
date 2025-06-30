<?php

namespace App\Http\Livewire\Event;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Event;
use App\Models\Guest;
use App\Models\Venue;
use Ramsey\Uuid\Uuid;
use Livewire\Component;
use App\Models\EventItem;
use App\Models\Department;
use App\Models\EventGuest;
use App\Models\FileUpload;
use App\Models\Facilitator;
use Illuminate\Http\Request;
// use http\Env\Request;
use App\Models\ApprovalLevel;
use App\Models\EventCategory;
use Livewire\WithFileUploads;
use App\Models\FacilitatorItem;
use Illuminate\Validation\Rule;
use Symfony\Component\Uid\Ulid;
use App\Models\ApprovalWorkflow;
use App\Models\EventFacilitator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use App\Mail\ApprovalNotifications;
use Illuminate\Support\Facades\Log;
use App\Models\EventFacilitatorItem;
use App\Models\EventItemsManagement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use App\Mail\FacilitatorNotification;
use Illuminate\Support\Facades\Storage;
use App\Traits\NotificationForApprovals;
use Illuminate\Support\Facades\Response;
use Illuminate\Database\Eloquent\Builder;
use App\Models\TemporaryEventFacilitatorItem;


class ManageEvent extends Component
{

    use WithFileUploads;
    use NotificationForApprovals;

    public $eventId, $eventUlid, $eventCategoryId,$fileName,$comment,$eventDetails,$eventTypeAndVenue,$eventVenueCharges,$eventFacilitationDetails,$eventItemTotals,$isEventRequestBeingRevised = FALSE,$eventRequestRevisionDetails = [];
    public $file, $filePath, $registration_charges, $categoryCharges = [], $categories, $selectedCategories = [], $blendedCategoryId,  $hasRegistrationFees, $eventCharges, $availableFacilitators, $selectedFacilitators, $wasRequestSubmitted = FALSE;
    public $venueRequiresApproval = FALSE, $facilitatorsSelected = FALSE, $eventCreatorName;
    public $selectedFacilitatorItems = [];
    public $guests = [];
    public $editingGuestId = null;
    public $editableGuest = [
        'last_name' => '',
        'first_name' => '',
        'phone' => '',
        'email' => '',
        'is_vip' => false,
        'id_passport_no' => '',
        'consent' => false,
    ];

    protected $rules = [
        'editableGuest.phone' => ['required', 'regex:/^\+?(\d{1,3})?[-.\s]?\(?\d{1,4}?\)?[-.\s]?\d{1,4}[-.\s]?\d{1,4}[-.\s]?\d{1,9}$/'],
        'editableGuest.email' => 'required|email',
        'editableGuest.id_passport_no' => [
            'required',
            'string',
            'max:255',
            // Unique rule will be applied dynamically in updateGuest
        ],
    ];

    protected $messages = [
        'editableGuest.phone.required' => 'The phone number field cannot be empty.',
        'editableGuest.phone.regex' => 'Please enter a valid phone number.',
        'editableGuest.phone.max' => 'The phone number is invalid.',
        'editableGuest.email.required' => 'The email address field is required.',
        'editableGuest.email.email' => 'Please enter a valid email address.',
        'editableGuest.email.unique' => 'This email address is already associated with another guest in this event.',
        'editableGuest.id_passport_no' => 'The length of the id/Passport number cannot be greater than 10 charachters.',
    ];
    protected $listeners = ['refresh' => '$refresh'];

    # public $requestedUnits = [];
    public function mount($ulid)
    {
        $this->eventUlid = $ulid;
        // $this->eventId = Event::where(['ulid' => $ulid, 'active' => 1])->value('id');
        $this->eventId = Event::where(['ulid' => $ulid])->value('id');
        if(is_null($this->eventId)) {
            return redirect()->to('/dashboard');
        }

        $this->eventCreatorName = User::where('id', Event::where('ulid', $ulid)->value('user_id'))->value('last_name');
        # Begin - check for others allowed to 'manage the event'
        $canManageThisEvent = FALSE;
        $eventDepartment = Event::where(['ulid' => $ulid])->value('event_department');
        if(Auth::user()->id == Event::where(['ulid' => $ulid])->value('user_id')){
            $canManageThisEvent = TRUE;
        }
        if(DB::table('user_department')->where(['user_id' => Auth::user()->id, 'department_id' => $eventDepartment])->exists()){
            $canManageThisEvent = TRUE;
        }
        if (Auth::user()->hasRole('Admin') || Auth::user()->hasRole('EventsAdmin')) {
            $canManageThisEvent = TRUE;
        }
        if(!$canManageThisEvent){
            return redirect()->to('/dashboard');
        }

        if(Venue::where(['requires_approval' => 1, 'id' => Event::where('ulid', $ulid)->value('venue')])->exists()){
            $this->venueRequiresApproval = TRUE;
        }

        if(EventFacilitator::where(['event_id' => $this->eventId, 'active' => 1])->exists()){
            $this->facilitatorsSelected = TRUE;
        }
        # End - check for others allowed to 'manage the event'

        $this->message = '';
        $this->alert_class = '';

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
        $this->loadGuests();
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
            ->join('event_categories', 'event_categories.id', '=', 'events.event_category')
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
                'events.approved',
                'departments.dept_abbr',
                'departments.dept_name',
                'venue_types.name as venue_type_name',
                # 'venue_charges.charges as charges',
                'campuses.name as campus_name',
                'event_sub_categories.name as event_sub_category_name',
                'event_categories.name as event_category_name',
                'event_types.name as event_type_name',
                'venues.name as venue_name',
                'venues.description as venue_description',
                'venue_areas.name as venue_area_name',
                DB::raw("CONCAT(users.other_names,' ',users.last_name) AS created_by"),
            ))->get();

        # Begin Event Venue Charge Selection -----------------------------------

        # Get event type and venue
        $this->eventTypeAndVenue = Event::where('events.ulid', $ulid)->select(array('venue', 'event_type'))->get()->toArray();

        # Initialise the venue and the event type
        $venues = array_column($this->eventTypeAndVenue, 'venue');
        $eventTypes = array_column($this->eventTypeAndVenue, 'event_type');

        # Get the category of this event and check if it's for External events
        # If it is, the "for_external_event_owners" will be TRUE
        $eventCategory = EventCategory::where('id', Event::where('ulid', $ulid)->value('event_category'))
            ->select('id', 'name', 'for_external_event_owners')
            ->get()
            ->toArray();

        $isCategoryForExternalEvents = array_column($eventCategory, 'for_external_event_owners');
        # If category is for 'External events', use the event venue charge based on the Event Category Type, Venue and Event Type
        # The charge per Venue and Event Type is for Strathmore owned events, charge that includes the Event Category Type is for external owners.
        # Event Category Type will help determine the event owner (External | Internal)
        if($isCategoryForExternalEvents[0]){
            $this->eventVenueCharges = DB::table('venue_charges')
                ->whereIn('venue_id', $venues)
                ->whereIn('event_type_id', $eventTypes)
                ->where('event_owner_id', DB::table('event_owner_types')->where('is_for_external_owners', 1)->value('id'))
                ->value('charges');
        }else{
            # Foe any other category that is not 'External' use the event type charge (Event types: Full Day | Half Day)
            $this->eventVenueCharges = DB::table('venue_charges')
                ->whereIn('venue_id', $venues)
                ->whereIn('event_type_id', $eventTypes)
                ->value('charges');
        }

        if(is_null($this->eventVenueCharges)){
            $this->eventVenueCharges = 0;
        }
        # End Event Venue Charge Selection -----------------------------------

        $this->eventFacilitationDetails = Event::where(['events.ulid' => $ulid, 'event_facilitators.active' => 1])
            ->join('event_facilitators', 'event_facilitators.event_id', '=', 'events.id')
            ->join('facilitators', 'facilitators.id', '=', 'event_facilitators.facilitator_id')
            ->join('facilitator_items', 'facilitator_items.facilitator_id', '=', 'facilitators.id')
            ->join('facilitator_item_charges', 'facilitator_item_charges.facilitator_item_id', '=', 'facilitator_items.id')
            ->join('event_types', 'event_types.id', '=', 'facilitator_item_charges.event_type_id')
            ->select(array(
                'events.*',
                'facilitators.name',
                'facilitators.description as facilitator_description',
                'facilitator_items.is_sharable',
                'facilitator_items.id as item_id',
                'facilitator_items.name as item_name',
                'facilitator_items.description as item_description',
                'facilitator_item_charges.charges as item_charge',
                'facilitator_item_charges.event_type_id as event_type_charged',
                'event_types.name as event_type_name',
            ))
            ->get();

        $this->eventItemTotals = Event::where(['events.ulid' => $ulid, 'event_items.active' => 1])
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

        $this->selectedFacilitators = DB::table('event_facilitators')->where(['event_facilitators.event_id' => $this->eventId, 'event_facilitators.active' => 1])
            ->join('facilitators', 'facilitators.id', '=', 'event_facilitators.facilitator_id')
            ->join('users', 'users.id', '=', 'event_facilitators.created_by')
            ->select(array(
                'facilitators.id',
                'facilitators.name',
                'facilitators.description',
                'users.last_name',
                'users.username',
                'event_facilitators.updated_at'
            ))
            ->latest('event_facilitators.updated_at')
            ->distinct()
            ->get();

        $count = 0;
        $allSelectedFacilitators = [];
        foreach($this->selectedFacilitators as $selectedFacilitator){
            $allSelectedFacilitators[$count] = $selectedFacilitator->id;
            $count += 1;
        }

        // THERE MIGHT BE A NEED TO USE THE is_relegated COLUMN - LOOK INTO THAT LARRYLEGEND
        # Check if this event request exists in the Approval Workflow
        # If it does, then check if the action implies edit/revise
        # If it does, inform the user on the event management page
        if(ApprovalWorkflow::where('request_ulid', $this->eventUlid)->exists()){
            $this->isEventRequestBeingRevised = TRUE;
            $this->eventRequestRevisionDetails = ApprovalWorkflow::where(['approval_workflows.request_ulid' => $this->eventUlid, 'approval_workflows.is_relegated' => 0, 'approval_level_statuses.implies_revise_action' => 1])
                ->join('approval_levels', 'approval_levels.id', '=', 'approval_workflows.approval_level_id')
                ->join('approval_level_statuses', 'approval_level_statuses.id', '=', 'approval_workflows.approval_level_status_id')
                ->join('users', 'users.id', '=', 'approval_workflows.action_by')
                ->select(array(
                    'approval_workflows.updated_at',
                    'approval_levels.level as approval_level',
                    'approval_level_statuses.status as action_taken',
                    DB::raw("CONCAT(users.other_names,' ',users.last_name) AS last_actioned_by"),
                ))->get()->toArray();
        }

        # Check if this request was already submitted for approval
        if(DB::table('event_request_approval_requisitions')->where(['request_ulid' => $ulid, 'active' => 1])->exists()){
            $this->wasRequestSubmitted = TRUE;
        }

        $this->availableFacilitators = Facilitator::join('facilitator_items', 'facilitators.id', '=', 'facilitator_items.facilitator_id')
            ->where('facilitators.active', 1)
            ->where('facilitator_items.active', 1)
            ->whereNotIn('facilitators.id', $allSelectedFacilitators)
            ->select('facilitators.*')
            ->distinct()
            ->get();
    }

    # Check if this event item has been actioned at the approval stage (whether accepted or rejected)
    public function checkIfItemWasActionedAtApprovalStage($eventUlid, $item_id){
        # 2 means 'Not actioned' at all
        $actionStatus = 2;
        if(EventItemsManagement::where(['event_ulid' => $eventUlid, 'facilitator_item_id' => $item_id])->exists()){
            $itemActionedStatus = EventItemsManagement::where(['event_ulid' => $eventUlid, 'facilitator_item_id' => $item_id])
                ->latest('created_at')->value('action');
            $actionStatus = $itemActionedStatus;
        }
        return $actionStatus;
    }

    public function addFacilitatorItemToCart(Request $request)
    {
        if(!is_numeric($request->get('itemUnitsValue'))){
            if(empty($request->get('itemUnitsValue'))){
                return response()->json(["error" => true, "message" => "Error: Only numeric values are allowed. If you are UPDATING this item then the number displayed is simply a placeholder."]);
            }else{
                return response()->json(["error" => true, "message" => "Error: Only numeric values are allowed."]);
            }
        }

        # Get the facilitator ID for the facilitator item
        $facilitatorID = FacilitatorItem::where('id', $request->get('itemIDValue'))->value('facilitator_id');

        # Begin check if this submission is due to an existing 'Revise' action in the approval workflow
        $requestUlid = Event::where('id', $request->get('eventId'))->value('ulid');
        // If this event request exists in the workflow
        if(ApprovalWorkflow::where(['request_ulid' => $requestUlid, 'is_relegated' => 0])->exists()){
            // If this item already exists in the event_items table and is active but rejected
            $IDIfExistsInEventItems = EventItem::where(['event_id' => $request->get('eventId'), 'facilitator_item_id' => $request->get('itemIDValue'), 'active' => 1, 'rejected' => 1])->value('id');
            // Insert the updated item afresh then deactivate the previous entry
            if(!is_null($IDIfExistsInEventItems)){
                // Initialize the array for the item entry anew
                $updatedItemInsertArray = array(
                    'event_id' => $request->get('eventId'),
                    'facilitator_id' => $facilitatorID,
                    'facilitator_item_id' => $request->get('itemIDValue'),
                    'added_by' => auth()->user()->id,
                    'units' => $request->get('itemUnitsValue'),
                    'charges' => str_replace(',', '', $request->get('itemChargeValue')),
                    'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                    'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
                );
                // Before inserting anew, set the existing entry to inactive
                if(EventItem::where('id', $IDIfExistsInEventItems)->update(['active' => 0, 'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))])){
                    // If the deactivation was successful:
                    // Insert the new item in the event items table
                    if(EventItem::insert($updatedItemInsertArray)){
                        // If successful, relegate all the existing entries in the approval workflows table
                        // This is because the approval process flow has to start from the beginning
                        ApprovalWorkflow::where(['request_ulid' => $requestUlid])->update(['is_relegated' => 1, 'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))]);
                        // Delete the entry in the event_items_management junction table
                        EventItemsManagement::where(['event_ulid' => $requestUlid, 'facilitator_item_id' => $request->get('itemIDValue')])->delete();
                        return response()->json(["error" => false, "message" => "Success: Item edited/revised successfully."]);
                    } else{
                        return response()->json(["error" => true, "message" => "Error: Could not edit/revise item."]);
                    }
                }
            }
        }
        # End check if this submission is due to an existing 'Revise' action in the approval workflow

        # Regular save and update logic, it won't be affected by the code above
        $insertArray = array(
            'event_id' => $request->get('eventId'),
            'facilitator_id' => $facilitatorID,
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

    public function loadGuests()
    {
        $this->guests = EventGuest::where('event_id', $this->eventId)->get()->toArray();
    }

    public function getCartItems(Request $request){

        $this->selectedFacilitatorItems = DB::table('event_items')
            ->where(['event_items.event_id' => $request->get('eventId'), 'event_items.approved' => 0, 'event_items.active' => 1])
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
        if ($this->file instanceof UploadedFile) {
            $this->fileName = $this->file->getClientOriginalName();
        }
    }

    public function confirmClearFile()
    {
        $this->file = null;
        $this->fileName = null;
        $this->filePath = null;

        // EventGuest::where('event_id', $this->eventId)->delete();
        FileUpload::where('event_id', $this->eventId)->delete();

        session()->forget('fileName');

        $this->dispatchBrowserEvent('clear-file');
        $this->reset(['file', 'guests']);
    }


    public function uploadDocument()
    {
        $existingUpload = FileUpload::where('event_id', $this->eventId)->first();
        if ($existingUpload) {
            $existingUpload->comment = $this->comment ?: $existingUpload->comment;
            $existingUpload->save();

            session()->flash('alert-class', 'alert-info');
            session()->flash('update-message', 'Updated Successfully!');
            return;
        }

        $this->validate([
            'file' => 'required|file|mimes:xlsx',
            'eventId' => 'required|exists:events,id',
        ]);

        $file = $this->file;
        $originalFileName = $file->getClientOriginalName();
        $filePath = $file->storeAs('guestList', $originalFileName);

        if (!$filePath) {
            session()->flash('alert-class', 'alert-danger');
            session()->flash('auth-message', 'Failed to store the file.');
            return;
        }

        $fileUpload = new FileUpload([
            'event_id' => $this->eventId,
            'created_by' => Auth::user()->id,
            'comment' => $this->comment,
            'file_path' => $filePath,
        ]);
        $fileUpload->save();

        $this->fileName = basename($originalFileName);

        $excelData = Excel::toCollection([], $file)->first();
        if (!$excelData || $excelData->isEmpty()) {
            session()->flash('alert-class', 'alert-warning');
            session()->flash('auth-message', 'Warning: Uploaded file is empty.');
            return;
        }

        $headerRow = $excelData->shift()->toArray();
        $guestCount = 0;
        $validGuestCount = 0;

        $phoneNumberPattern = '/^\+?(\d{1,3})?[-.\s]?\(?\d{1,4}?\)?[-.\s]?\d{1,4}[-.\s]?\d{1,4}[-.\s]?\d{1,9}$/';
        foreach ($excelData as $row) {
            $guestCount++;

            if (empty(array_filter($row->toArray(), function ($value) {
                return $value !== null;
            }))) {
                continue;
            }

            $requiredFields = ['Last Name', 'First Name', 'Phone', 'Email', 'IS VIP? (Yes/No)', 'Id/Passport Number', 'Photography Consent? (Yes/No)'];
            foreach ($requiredFields as $index => $field) {
                if (!isset($row[$index])) {
                    continue;
                }

                if (empty($row[$index]) && in_array($field, $requiredFields)) {
                    Log::info('Missing required field:', ['index' => $index, 'field' => $field, 'row' => $row->toArray()]);
                    session()->flash('alert-class', 'alert-warning');
                    session()->flash('auth-message', 'Warning: Required fields are missing in the uploaded file.');
                    return;
                }
            }

            if (!preg_match($phoneNumberPattern, $row[2])) {
                Log::info('Invalid phone number:', ['phone' => $row[2]]);
                session()->flash('alert-class', 'alert-warning');
                session()->flash('auth-message', 'Warning: Invalid phone number format in the uploaded file.');
                return;
            }

            // $existingGuestById = EventGuest::where('id_passport_no', $row[5])->where('event_id', $this->eventId)->first();
            // if ($existingGuestById) {
            //     Log::info('Skipping duplicate id_passport_no:', ['id_passport_no' => $row[5]]);
            //     continue;
            // }

            $existingGuest = EventGuest::where('email', $row[3])->where('event_id', $this->eventId)->first();
            if ($existingGuest) {
                Log::info('Skipping duplicate email:', ['email' => $row[3]]);
                continue;
            }

            $guest = new EventGuest([
                'ulid' => Ulid::generate(),
                'last_name' => $row[0] ?? null,
                'first_name' => $row[1] ?? null,
                'phone' => $row[2] ?? null,
                'email' => $row[3] ?? null,
                'is_vip' => isset($row[4]) && strtoupper($row[4]) === 'YES',
                'id_passport_no' => $row[5] ?? null,
                'consent' => isset($row[6]) && strtoupper($row[6]) === 'YES',
                'event_id' => $this->eventId,
                'via_fileupload' => true,
            ]);

            $validGuestCount++;
            $guest->save();
        }

        $event = Event::find($this->eventId);
        if ($validGuestCount > $event->no_of_attendees) {
            session()->flash('alert-class', 'alert-warning');
            session()->flash('auth-message', 'Warning: The guest list exceeds the allowed number of attendees for this event. Please check your uploaded file.');
            Storage::delete($filePath);
            return;
        }

        $this->loadGuests();
        session()->put('fileName', $this->fileName);
        session()->flash('message', 'Guest List was successfully uploaded!');
        $this->dispatchBrowserEvent('page-refresh');

    }
    public function editGuest($guestId)
    {
        $this->editingGuestId = $guestId;
        $guest = EventGuest::find($guestId);

        if ($guest) {
            $this->editableGuest = [
                'last_name' => $guest->last_name,
                'first_name' => $guest->first_name,
                'phone' => $guest->phone,
                'email' => $guest->email,
                'is_vip' => $guest->is_vip,
                'id_passport_no' => $guest->id_passport_no,
                'consent' => $guest->consent,
            ];
        }
    }

    public function updateGuest($guestId)
    {
        $this->validate([
            'editableGuest.phone' => [
                'required',
                'max:14',
                'regex:/^\+?(\d{1,3})?[-.\s]?\(?\d{1,4}?\)?[-.\s]?\d{1,4}[-.\s]?\d{1,4}[-.\s]?\d{1,9}$/'
            ],
            'editableGuest.id_passport_no' => [
                'required',
                'max:10',
            ],
            'editableGuest.email' => [
                'required',
                'email',
                Rule::unique('event_guests', 'email')
                    ->where(function ($query) {
                        return $query->where('event_id', $this->eventId);
                    })
                    ->ignore($guestId)
            ],
        ], $this->messages);

        $guest = EventGuest::find($guestId);

        if ($guest) {
            $guest->update($this->editableGuest);
            $this->loadGuests();

            $this->editingGuestId = null;
            $this->reset('editableGuest');

            session()->flash('alert-class', 'alert-success');
            session()->flash('update-message', 'Guest updated successfully!');
            $this->dispatchBrowserEvent('page-refresh');
        } else {
            session()->flash('alert-class', 'alert-danger');
            session()->flash('update-message', 'Guest not found.');
        }
    }

    public function cancelEdit()
    {
        $this->editingGuestId = null;
        $this->reset('editableGuest');
    }


    public function checkIfPresentEventItems(){
        $eventFacilitators = DB::table('event_facilitators')
            ->where(['event_facilitators.event_id' => request()->get('eventId'), 'event_facilitators.active' => 1])
            ->join('facilitators', 'facilitators.id', '=', 'event_facilitators.facilitator_id')
            ->select(array(
                'facilitators.id as facilitator_id',
                'facilitators.description as facilitator_name',
            ))
            ->get();

        $facilitatorNames = [];
        $i = $eventFacilitators->count();
        $facilitatorsList = '';
        foreach($eventFacilitators as $eventFacilitator){
            $facilitatorNames[$i] = $eventFacilitator->facilitator_name;
            $i -= 1;

            if(!DB::table('event_items')->where(['event_id' => request()->get('eventId'), 'active' => 1, 'facilitator_id' => $eventFacilitator->facilitator_id])->exists()){
                $facilitatorsList .= $eventFacilitator->facilitator_name.'. ';
            }
        }

        if(empty($facilitatorsList)){
            return response()->json(["error" => false, "title" => "You are all set!", "confirmButtonText" => "Submit", "cancelButtonText" => "Let me double-check", "message" => ""]);
        }

        return response()->json(["error" => false, "title" => "Facilitator Items Missing!", "confirmButtonText" => "Submit anyway", "cancelButtonText" => "Let me add the items", "message" => "You have not added any items for the following facilitators to your cart: ".$facilitatorsList]);
    }

    public function updateFacilitator(){
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        if(request()->get('actionType') == 0){
            if(EventItem::where(['facilitator_id' => request()->get('facilitatorId'), 'active' => 1, 'event_id' => request()->get('eventId')])->exists()){
                return response()->json(["error" => true, "title" => "Facilitator in Cart!", "message" => "A facilitator with items in your cart cannot be dropped."]);
            }else{
                $updateArray = array(
                    'dropped_by' => auth()->user()->id,
                    'updated_at' => Carbon::now(),
                    'active' => 0,
                );
                if(DB::table('event_facilitators')->where(['facilitator_id' => request()->get('facilitatorId'), 'event_id' => request()->get('eventId')])->update($updateArray)){
                    return response()->json(["error" => false, "title" => "Facilitator Dropped!", "message" => "The facilitator has been dropped successfully."]);
                }
            }
        }else{
            $addFacilitator = DB::table('event_facilitators')->insert([
                'event_id' => request()->get('eventId'),
                'facilitator_id' => request()->get('facilitatorId'),
                'created_by' => auth()->user()->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'active' => 1,
            ]);
            if($addFacilitator){
                return response()->json(["error" => false, "title" => "Facilitator Added!", "message" => "The facilitator has been added successfully."]);
            }
        }
    }

    public function handleRequestAndNotify()
    {
        // DB::table('event_items')->where(['event_id' => $request->get('eventId'), 'facilitator_item_id' => $request->get('itemIDValue')])->exists()

        /*if(!DB::table('event_items')->where(['event_id' => $this->eventUlid, 'active' => 1])->exists()){
            $this->message = 'Test';
            $this->alert_class = 'alert-danger';
        }*/

        /*dd('Hit Submit');

        session()->flash('error', 'Please enter the registration charges for the event.');
        $this->emit('refreshComponent');*/
        /*return back();*/
        // dd($this->eventUlid);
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
        if (!ApprovalWorkflow::where(['request_ulid' => $ulid, 'is_relegated' => 0])->exists()) {
            $canBeSubmitted = 1;
        }

        // Check if the event request has been declined/rejected (at any level) and also didn't get fully approved across all levels, and accepted by the requester
        if (ApprovalWorkflow::where(['request_ulid' => $ulid, 'approved' => 0, 'is_relegated' => 0])->exists() && Event::where(['ulid' => $ulid, 'approved' => 0])->exists()) {
            $canBeSubmitted = 1;
        }

        if ($canBeSubmitted) {
            // Set all existing approval submissions for this request to FALSE
            DB::table('event_request_approval_requisitions')->where('request_ulid', $ulid)->update(['active' => 0]);

            // Allow new submissions
            $approvalRequisition = [
                'request_ulid' => $ulid,
                'requested_by' => auth()->user()->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
            DB::table('event_request_approval_requisitions')->insert($approvalRequisition);


            $event = Event::where('ulid', $ulid)->first();
            if ($event && $event->is_facilitator_email_sent === 0) {
                $facilitators = DB::table('event_facilitators')
                    ->where('event_facilitators.event_id', $event->id)
                    ->join('facilitators', 'facilitators.id', '=', 'event_facilitators.facilitator_id')
                    ->whereExists(function ($query) use ($event) {
                        $query->select(DB::raw(1))
                            ->from('event_items')
                            ->whereRaw('event_items.facilitator_id = facilitators.id')
                            ->where('event_items.event_id', $event->id)
                            ->where('event_items.active', 1);
                    })
                    ->select('facilitators.*')
                    ->distinct('facilitators.id')
                    ->get();
                Log::info('Found ' . $facilitators->count() . ' facilitators with items for event: ' . $event->title);
                foreach ($facilitators as $facilitator) {
                    if (!empty($facilitator->email)) {
                        try {
                            $user = auth()->user();
                            $preparedData = $this->prepareEmailData($event, $user, $facilitator->id);
                            Mail::to($facilitator->email)->send(new FacilitatorNotification($preparedData));
                        } catch (\Exception $e) {
                            Log::error('Failed to send FacilitatorNotification: ' . $e->getMessage());
                        }
                    }
                }

                $event->is_facilitator_email_sent = 1;
                $event->save();
            }

            return redirect()->route('event-approval', ['ulid' => $ulid]);
        } else {
            Log::warning('This request was already submitted for approval');
            return redirect()->back()->with('warning', 'This request was already submitted for approval');
        }
    }

    protected function prepareEmailData($event, $user, $facilitatorId = null)
    {
        $query =  DB::table('facilitators')
            ->join('event_facilitators', 'facilitators.id', '=', 'event_facilitators.facilitator_id')
            ->where('event_facilitators.event_id', $event->id)
            ->where('event_facilitators.active', 1);

        $facilitator = $query
            ->select('facilitators.name', 'facilitators.description')
            ->first();

        if ($facilitatorId) {
            $facilitator = $query->where('facilitators.id', $facilitatorId)->select('facilitators.name', 'facilitators.description')->first();
        }

        $workflow = ApprovalWorkflow::where('request_ulid', $event->ulid)->get()->last();
        $approvalLevel = null;
        $nextApprovalLevel = null;

        if ($workflow) {
            $approvalLevel = ApprovalLevel::find($workflow->approval_level_id);
            $nextApprovalLevel = ApprovalLevel::where('position', $approvalLevel->position + 1)->first();
            Log::info('Workflow trait: ' . json_encode($workflow));
        }

        if (!$approvalLevel) {
            $nextApprovalLevel = ApprovalLevel::query()->where('position', 1)->first();
            Log::info("No approval level found for workflow ID: " . json_encode($nextApprovalLevel));
        }

        // Calculate the event duration
        $start = Carbon::parse($event->start);
        $end = Carbon::parse($event->end);
        $duration = $start->diffForHumans($end, true); // Human-readable duration like "2 hours 30 minutes"

        return [
            'event_name' => $event->title,
            'name' => ($user->other_names ?? '') . ' ' . ($user->last_name ?? 'Last Name Not Provided'),
            'facilitator_name' => $facilitator ? $facilitator->name : 'Facilitator Not Assigned',
            'facilitator_description' => $facilitator ? $facilitator->description : 'Facilitator Not Assigned',
            'approval_level' => $nextApprovalLevel->level,
            'url' => route('event-approval', ['ulid' => $event->ulid]),
            'event_details' => [
                'title' => $event->title,
                'start' => $start->format('l, F j, Y g:i A'),
                'end' => $end->format('l, F j, Y g:i A'),
                'duration' => $duration,
                'purpose' => $event->purpose,
                'no_of_attendees' => $event->no_of_attendees,
                'vip_present' => $event->vip_present,
                'venue_name' => Venue::find($event->venue)->name,
            ],
        ];
    }

    public function deleteEventRequest()
    {
        FileUpload::where('event_id', $this->eventId)->delete();
        EventGuest::where('event_id', $this->eventId)->delete();
        Event::find($this->eventId)->delete();

        session()->flash('message', 'Event request deleted successfully.');
        return redirect()->route('dashboard');
    }

}
