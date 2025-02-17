<?php

namespace App\Http\Livewire\Event;

use App\Models\EventFacilitator;
use App\Models\User;
use App\Models\VenueApproval;
use Carbon\Carbon;
use App\Models\Event;
use App\Models\Venue;
use Livewire\Component;
use App\Models\Approver;
use App\Models\EventItem;
use Illuminate\Http\Request;
use App\Models\ApprovalLevel;
use App\Models\UserDepartment;
use Symfony\Component\Uid\Ulid;
use App\Models\ApprovalWorkflow;
use Illuminate\Support\Facades\DB;
use App\Models\ApprovalLevelStatus;
use App\Models\FacilitatorApproval;
use App\Models\EventItemsManagement;
use Illuminate\Support\Facades\Auth;
use App\Jobs\ApproverEmailNotification;
use App\Traits\NotificationForApprovals;

class EventApproval extends Component
{
    use NotificationForApprovals;
    public $eventId, $eventUlid, $approvalWorkflows, $approvalLevelsForThisDepartment, $approvalLevelStatuses = [], $approvalLevels, $eventDetails, $eventFacilitationDetails, $eventCharges, $eventTypeAndVenue, $eventDate, $sharableEvents, $eventDepartment;
    public $facilitatorsUserCanApprove, $facilitatorItemsUserCanApprove, $venueRequiresApproval = FALSE, $facilitatorsSelected = FALSE, $eventCreatorName;

    protected $listeners = ['refresh' => '$refresh'];
    public function mount($ulid)
    {
        $this->eventUlid = $ulid;
        $this->eventId = Event::where(['ulid' => $ulid, 'active' => 1])->value('id');
        if (is_null($this->eventId)) {
            return redirect()->to('/dashboard');
        }

        $this->eventCreatorName = User::where('id', Event::where('ulid', $ulid)->value('user_id'))->value('last_name');
        # Begin - check for others allowed to 'manage the event'
        /*$canManageThisEvent = FALSE;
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
        }*/
        # End - check for others allowed to 'manage the event'

        if(Venue::where(['requires_approval' => 1, 'id' => Event::where('ulid', $ulid)->value('venue')])->exists()){
            $this->venueRequiresApproval = TRUE;
        }

        if(EventFacilitator::where(['event_id' => $this->eventId, 'active' => 1])->exists()){
            $this->facilitatorsSelected = TRUE;
        }

        $this->approvalWorkflows = ApprovalWorkflow::where('request_ulid', $ulid)->get();

        $this->eventDetails = Event::where('events.ulid', $ulid)
            ->join('departments', 'departments.id', '=', 'events.event_department')
            ->join('venue_types', 'venue_types.id', '=', 'events.venue_type')
            ->join('campuses', 'campuses.id', '=', 'venue_types.campus')
            ->join('event_sub_categories', 'event_sub_categories.id', '=', 'events.event_sub_category')
            ->join('event_categories', 'event_categories.id', '=', 'events.event_category')
            ->join('event_types', 'event_types.id', '=', 'events.event_type')
            ->join('venues', 'venues.id', '=', 'events.venue')
            ->join('venue_areas', 'venue_areas.id', '=', 'venues.venue_area')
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
                'events.user_id as event_requester',
                'departments.dept_abbr',
                'departments.dept_name',
                'venue_types.name as venue_type_name',
                'campuses.name as campus_name',
                'event_sub_categories.name as event_sub_category_name',
                'event_categories.name as event_category_name',
                'event_types.name as event_type_name',
                'venues.name as venue_name',
                'venues.description as venue_description',
                'venues.id as venue_id',
                'venue_areas.name as venue_area_name',
                'venue_areas.id as venue_area_id',
                DB::raw("CONCAT(users.other_names,' ',users.last_name) AS created_by"),
            ))->get();

        $this->eventTypeAndVenue = Event::where('events.ulid', $ulid)->select(array('venue', 'event_type'))->get()->toArray();

        $venues = array_column($this->eventTypeAndVenue, 'venue');
        $eventTypes = array_column($this->eventTypeAndVenue, 'event_type');

        $this->eventCharges = DB::table('venue_charges')
            ->whereIn('venue_id', $venues)
            ->whereIn('event_type_id', $eventTypes)
            ->value('charges');

        # $this->approvalLevelStatuses = ApprovalLevelStatus::where('active', 1)->get();
        $this->approvalLevels = ApprovalLevel::where('active', 1)->orderBy('position','ASC')->get();

        $counter = 0;
        if(!empty($this->approvalLevels)){
            foreach($this->approvalLevels as $approvalLevel){
                $this->approvalLevelStatuses[$counter] = [
                    'approval_level_id' => $approvalLevel->id,
                    'approval_levels' => ApprovalLevelStatus::where(['active' => 1, 'approval_level_id' => $approvalLevel->id])->get(),
                ];
                $counter++;
            }
        }

        # Begin SKIP FACILITATOR APPROVAL if no facilitators (or facilitator items) were selected ---------------------------------------------------------
        # Get the approval level that is an 'Facilitator Approver' level
        $facilitatorApproverID = ApprovalLevel::where(['is_facilitator_approver' => 1, 'active' => 1])->value('id');
        # If the 'Facilitator Approver' level was found
        if(!is_null($facilitatorApproverID)){
            # Check in the Workflow if this approval level already exists - for this event request
            $doesThisApprovalExist = ApprovalWorkflow::where(['approval_level_id' => $facilitatorApproverID, 'request_ulid' => $this->eventUlid])->exists();
            # If it does not exist in the Workflow
            if(!$doesThisApprovalExist){
                # Get all the facilitators selected for this event
                $eventFacilitators = DB::table('event_facilitators')->where(['active' => 1, 'event_id' => $this->eventId])->get();
                # Get the 'approval' level status that implies skip a given level
                $skipLevelStatusID = ApprovalLevelStatus::where(['implies_skip_level' => 1, 'active' => 1])->value('id');
                # If there are event facilitators selected for this event
                # This (IF) condition checks if the Requester selected some facilitators but didn't select any items from any of them
                # The aim is to SKIP the Facilitator Approval requirement if no items from the selected facilitators were added to cart
                if($eventFacilitators->count() > 0){
                    # Initialise the event facilitators items count
                    $eventFacilitatorItems = 0; // Initialize as FALSE
                    # For each event facilitator selected for this event
                    foreach($eventFacilitators as $eventFacilitator){
                        # Check if there's any Facilitator whose item has been selected (added to cart) for this event
                        if(DB::table('event_items')->where(['active' => 1, 'event_id' => $this->eventId, 'facilitator_id' => $eventFacilitator->facilitator_id])->exists()){
                            # If there is, increase the count by exactly one
                            $eventFacilitatorItems = 1; // Re-initialize as TRUE
                        }
                    }
                    # If for each facilitator, there are no facilitator items selected (added to cart) for this event, SKIP THE FACILITATOR APPROVAL LEVEL
                    # ====================================================================================================================================
                    if($eventFacilitatorItems == 0){
                        // Create a new record in the approval_workflows table
                        // This record will register the 'Facilitator Approver' level in the approval workflow but with the 'SKIP' status
                        // This is because no facilitators will be required to approve.
                        $approverID = Approver::where(['user_id' => Event::where('ulid', $ulid)->value('user_id'), 'approval_level_id' => $facilitatorApproverID, 'department_id' => Event::where('ulid', $ulid)->value('event_department')])->value('id');
                        ApprovalWorkflow::create([
                            'ulid' => uniqid(), // Generate a unique id
                            // 'approver_id' => Event::where('ulid', $ulid)->value('user_id'),
                            'approver_id' => $approverID,
                            'approval_level_status_id' => $skipLevelStatusID,
                            'request_ulid' => $ulid,
                            'approval_level_id' => $facilitatorApproverID,
                            'action_by' => Event::where('ulid', $ulid)->value('user_id'),
                            'approved' => 1,
                        ]);
                    }
                }else{
                    # This (ELSE) condition checks if the Requester DID NOT SELECT ANY FACILITATORS for this event
                    # If there are no facilitators selected for this event, SKIP THE FACILITATOR APPROVAL LEVEL
                    # ==========================================================================================
                    # Check if this 'approver' exists in the Approvers table, if not, create them
                    # This could be any basic user, hence the reason for creating them with th active = 0 status
                    if(!Approver::where(['user_id' => Event::where('ulid', $ulid)->value('user_id'), 'approval_level_id' => $facilitatorApproverID, 'department_id' => Event::where('ulid', $ulid)->value('event_department')])->exists()){
                        # If the 'approver' does not exist in the Approvers table, add them
                        Approver::create([
                            'ulid' => uniqid(),
                            'approval_level_id' => $facilitatorApproverID,
                            'user_id' => Event::where('ulid', $ulid)->value('user_id'),
                            'department_id' => Event::where('ulid', $ulid)->value('event_department'),
                            'active' => 0, // This can be updated via the front-end
                            'can_approve_own_requests' => 1,
                        ]);
                    }
                    $approverID = Approver::where(['user_id' => Event::where('ulid', $ulid)->value('user_id'), 'approval_level_id' => $facilitatorApproverID, 'department_id' => Event::where('ulid', $ulid)->value('event_department')])->value('id');
                    // Create a new record in the approval_workflows table
                    ApprovalWorkflow::create([
                        'ulid' => uniqid(), // Generate a unique id
                        'approver_id' => $approverID,
                        'approval_level_status_id' => $skipLevelStatusID,
                        'request_ulid' => $ulid,
                        'approval_level_id' => $facilitatorApproverID,
                        'action_by' => Event::where('ulid', $ulid)->value('user_id'),
                        'approved' => 1,
                    ]);
                }
            }
        }
        # End SKIP FACILITATOR APPROVAL if no facilitators (or facilitator items) selected ---------------------------------------------------------

        $this->eventFacilitationDetails = EventItem::where(['event_items.event_id' => $this->eventId, 'event_items.active' => 1])
            ->join('facilitator_items','facilitator_items.id','=','event_items.facilitator_item_id')
            ->join('facilitators','facilitators.id','=','facilitator_items.facilitator_id')
            ->select(array(
                'facilitator_items.id as item_id',
                'facilitators.name as name',
                'facilitator_items.name as item_name',
                'facilitator_items.is_sharable as is_sharable',
                'event_items.units as units',
                'event_items.charges as charges',
            ))->get();

        $this->eventDate = Event::where(['ulid' => $ulid, 'active' => 1])->value('end');
        $dateOnly = date('Y-m-d', strtotime($this->eventDate));

        $this->sharableEvents = DB::table('events')
            ->whereDate('events.start', '>=', DB::raw("DATE_SUB('$dateOnly', INTERVAL 1 DAY)"))
            ->whereDate('events.start', '<=', DB::raw("DATE_ADD('$dateOnly', INTERVAL 1 DAY)"))
            ->where('events.approved', 1)
            ->where('facilitator_items.is_sharable', 1)
            ->join('event_items','event_items.event_id','=','events.id')
            ->join('facilitator_items','facilitator_items.id','=','event_items.facilitator_item_id')
            ->get();

        # Get the Event Department that Owns the Event
        $this->eventDepartment = Event::where(['ulid' => $ulid, 'active' => 1])->value('event_department');

        # Get event facilitator items (facilitator approvers and facilitator items for the event)
        $this->facilitatorsUserCanApprove = FacilitatorApproval::where(['approver_id' => auth()->user()->id, 'active' => 1])->select(array('facilitator_id'))->get()->toArray();
        $facilitatorIds = array_column($this->facilitatorsUserCanApprove, 'facilitator_id');
        # Get only the event items that the currently logged in user can approve
        $this->facilitatorItemsUserCanApprove = EventItem::where(['event_items.event_id' => $this->eventId, 'event_items.active' => 1])
            ->whereIn('facilitators.id', $facilitatorIds)
            ->join('facilitator_items','facilitator_items.id','=','event_items.facilitator_item_id')
            ->join('facilitators','facilitators.id','=','facilitator_items.facilitator_id')
            ->select(array(
                'facilitator_items.id as item_id',
                'facilitators.id as facilitator_id',
                'facilitators.name as name',
                'facilitators.description as description',
                'facilitator_items.name as item_name',
                'facilitator_items.is_sharable',
                'event_items.units as units',
                'event_items.approved as accepted',
                'event_items.charges',
            ))->get();
    }

    public static function getLocallyManagedVenues($eventVenueID, $eventVenueAreaID){
        $doesVenueExist = Venue::where(['id' => $eventVenueID, 'default_display_managed_venues' => 1])->first();
        if(!is_null($doesVenueExist)){
            $venues = Venue::where(['venue_area' => $eventVenueAreaID, 'active' => 1, 'default_display_managed_venues' => 0])->get();
            return $venues;
        }
        return false;
    }

    public function allocateLocallyManagedVenue(Request $request){
        $updateArray = array(
            'venue' => $request->get('selectedVenue'),
            'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))
        );
        if(Event::where('ulid', $request->get('eventUlid'))->update($updateArray)){
            $event = Event::query()->firstWhere('ulid', $request->get('eventUlid'));
            $event->venue_assigned_email_sent = true;
            $event->save();
            return response()->json(["error" => false, "message" => "Success: Event venue allocated successfully."]);
        }else{
            return response()->json(["error" => true, "message" => "Error: Could not allocate event venue."]);
        }
    }

    public static function getDepartmentApproversAtAGivenLevel($approvalLevel, $department){
        # Check if there exists approvers at this level - for this department (that owns the event)
        if(Approver::where(['active' => 1, 'department_id' => $department, 'approval_level_id' => $approvalLevel])->exists()){
            # Find approvers at this level, sometimes it can be empty (i.e. the count() will be 0) if an approver user account is inactive
            $approversAtThisLevel = Approver::where(['users.active' => 1, 'approvers.active' => 1, 'department_id' => $department, 'approval_level_id' => $approvalLevel])
                ->join('users', 'users.id', '=', 'approvers.user_id')
                ->get(array(
                    'users.id as user_id',
                    'users.last_name',
                    'users.other_names',
                    'users.email',
                    'approvers.approval_level_id',
                    'approvers.can_approve_own_requests',
                ));
            return $approversAtThisLevel;
        }else{
            return false;
        }
    }

    public static function getFacilitatorApprovers($requestId){
        $selectedEventFacilitators = Event::where('events.id', $requestId)
            ->join('event_facilitators', 'event_facilitators.event_id', '=', 'events.id')
            ->join('facilitators', 'facilitators.id', '=', 'event_facilitators.facilitator_id')
            ->join('facilitator_approvers', 'facilitator_approvers.facilitator_id', '=', 'facilitators.id')
            ->join('users', 'users.id', '=', 'facilitator_approvers.approver_id')
            ->get(array(
                'users.id as user_id',
                'users.last_name',
                'users.other_names',
                'users.email',
                'facilitators.name as facilitator_name',
                'facilitators.description as facilitator_description',
            ));

        if($selectedEventFacilitators->count() > 0){
            return $selectedEventFacilitators;
        }else{
            return false;
        }
    }

    public static function getApprovalWorkflowForThisLevel($requestUlid, $approvalLevel){
        # Check if for this event request, and at this level, there exists a record in the workflow
        if(ApprovalWorkflow::where(['request_ulid' => $requestUlid, 'approval_level_id' => $approvalLevel, 'is_relegated' => 0])->exists()){
            # Find the action taken and the person 'responsible'
            $actionByAtThisLevel = ApprovalWorkflow::where(['approval_workflows.request_ulid' => $requestUlid, 'approval_workflows.approval_level_id' => $approvalLevel, 'approval_workflows.is_relegated' => 0])
                ->join('users', 'users.id', '=', 'approval_workflows.approver_id')
                ->join('approval_level_statuses', 'approval_level_statuses.id', '=', 'approval_workflows.approval_level_status_id')
                ->get(array(
                    'users.id as user_id',
                    'users.last_name',
                    'users.other_names',
                    'users.email',
                    'approval_workflows.updated_at',
                    'approval_level_statuses.status',
                    'approval_level_statuses.is_green_light',
                    'approval_level_statuses.implies_skip_level',
                    'approval_level_statuses.implies_revise_action',
                    'approval_level_statuses.implies_rejection',
                ));
            return $actionByAtThisLevel;
        }else{
            return false;
        }
    }

    public static function checkIfApprovalWorkflowLevelIsNextInLine($requestUlid, $department, $approvalLevel){
        # Get all active approval levels for the given department, this is to ensure that a certain approval level is applicable to that given department (that owns the event)
        $departmentApprovalLevels = Approver::where(['active' => 1, 'department_id' => $department])->groupby('department_id', 'approval_level_id')->distinct()->select('department_id', 'approval_level_id')->get();

        $currentApprovalLevel = 0;
        $isLevelNextInLineInTheWorkflow = 0;

        # Some level(s) found? If yes...
        if($departmentApprovalLevels->count() > 0){
            // static $appApprovalLevelsNotInQueue = [];
            $appApprovalLevelsInQueue = [];
            $appApprovalLevelsNotInQueue = [];

            # Transform result to array, then store the approval levels in the $allApprovalLevelsInDepartment array
            $allDepartmentApprovalLevels = $departmentApprovalLevels->toArray();
            $allApprovalLevelsInDepartment = [];
            foreach($allDepartmentApprovalLevels as $aDepartmentApprovalLevel){
                $allApprovalLevelsInDepartment[] = $aDepartmentApprovalLevel['approval_level_id'];
            }

            # Get all relevant (required) approval levels that are part of the $allApprovalLevelsInDepartment array, and store them in the $allApprovalLevelsInDepartmentByPosition array
            $departmentApprovalLevelsByPosition = ApprovalLevel::whereIn('id', $allApprovalLevelsInDepartment)->where(['active' => 1])->orderBy('position','ASC')->get()->toArray();
            $allApprovalLevelsInDepartmentByPosition = [];
            foreach($departmentApprovalLevelsByPosition as $departmentApprovalLevelByPosition){
                $allApprovalLevelsInDepartmentByPosition[] = $departmentApprovalLevelByPosition['id'];
                $appApprovalLevelsInQueue[] = $departmentApprovalLevelByPosition['id'];
            }

            # Check if the current approval level is in the $allApprovalLevelsInDepartmentByPosition array
            if(in_array($approvalLevel, $allApprovalLevelsInDepartmentByPosition)){
                # If there's nothing about this request in the workflow...
                if(!ApprovalWorkflow::where(['request_ulid' => $requestUlid, 'is_relegated' => 0])->exists()){
                    # ...the approval level in the first position should be the current approval level...
                    $currentApprovalLevel = $allApprovalLevelsInDepartmentByPosition[0];
                }else{
                    # ...first, check that there's no 'Decline' action in the workflow...
                    // if(!ApprovalWorkflow::where(['request_ulid' => $requestUlid, 'approved' => 0])->exists()){ // Was active until 2024.08.23, is_relegated = 0 means an active entry
                    if(!ApprovalWorkflow::where(['request_ulid' => $requestUlid, 'approved' => 0, 'is_relegated' => 0])->exists()){
                        # ...then get all approval levels in the workflow...
                        // $approvalLevelsInTheWorkflow = ApprovalWorkflow::where(['request_ulid' => $requestUlid]) // Was active until 2024.08.23, is_relegated = 0 means an active entry
                        $approvalLevelsInTheWorkflow = ApprovalWorkflow::where(['request_ulid' => $requestUlid, 'is_relegated' => 0])
                            ->groupby('request_ulid', 'approval_level_id')->distinct()
                            ->select('request_ulid', 'approval_level_id')->get()->toArray();

                        # If all applicable approval levels have not been added in the workflow
                        if(sizeof($allApprovalLevelsInDepartment) != sizeof($approvalLevelsInTheWorkflow)){
                            # ...and add them in the $appApprovalLevelsNotInQueue since they are not needed in the current approval level
                            foreach($approvalLevelsInTheWorkflow as $approvalLevelInTheWorkflow){
                                $appApprovalLevelsNotInQueue[] = $approvalLevelInTheWorkflow['approval_level_id'];
                            }

                            # Use array_diff() to get the difference
                            $difference = array_diff($appApprovalLevelsInQueue, $appApprovalLevelsNotInQueue);
                            # Reindex the resulting array
                            $difference = array_values($difference);

                            # Set the first array index as the current approval level
                            # if(!empty($difference) || !is_null($difference)){ // Commented by @lkasera - 2025-01-24
                            if(sizeof($difference) > 0){
                                $currentApprovalLevel = $difference[0];
                            }
                        }
                    }
                }
            }
        }

        # Begin (done on 2024-12-19)
        # Check if the Facilitator Approval Level is listed as Level 1 in the approval levels...
        if(ApprovalLevel::where(['id' => $approvalLevel, 'position' => 1, 'is_facilitator_approver' => 1])->exists()){

            # Get all approvals in the workflow for this request
            $approvalsInTheWorkflow = ApprovalWorkflow::where(['request_ulid' => $requestUlid])->get();

            # If there are approvals in the workflow
            if($approvalsInTheWorkflow->count() > 0){
                # Check of the Facilitator approval level exists but was canceled (relegated)
                foreach($approvalsInTheWorkflow as $approvalInTheWorkflow){
                    if($approvalInTheWorkflow->approval_level_id == $approvalLevel && $approvalInTheWorkflow->is_relegated == 1){
                        $isLevelNextInLineInTheWorkflow = 1;
                    }
                }
            }
            else {
                # If there are no approvals in the workflow, the Facilitator Approval Level is the current approval level
                $isLevelNextInLineInTheWorkflow = 1;
            }

        } else {

            # Not done on 2024-12-19
            # If the approval level making an inquiry if it is next happens to be the current approval level, display the action buttons
            if($currentApprovalLevel == $approvalLevel){
                $isLevelNextInLineInTheWorkflow = 1;
            }

        }
        # End (done on 2024-12-19)

        return $isLevelNextInLineInTheWorkflow;
    }

    public function addToApprovalWorkflow($ulid, $approval_level_id, $approval_level_status_id, $approval_level_status_type, $is_requester_confirmation){

        $approved = 0;
        if($approval_level_status_type == 1){
            $approved = 1;
        }

        // Create a new record in the approval_workflows table
        ApprovalWorkflow::create([
            'ulid' => uniqid(), // Generate a unique id
            'approver_id' => auth()->user()->id,
            'approval_level_status_id' => $approval_level_status_id,
            'request_ulid' => $ulid,
            'approval_level_id' => $approval_level_id,
            'action_by' => auth()->user()->id,
            'approved' => $approved,
        ]);

        if($is_requester_confirmation == 1){
            // Event::where('events.ulid', $ulid)->update(array('approved' => 1));
            Event::where('events.ulid', $ulid)->update(array('approved' => $approved));

            $event = Event::where('ulid', $ulid)->first();

            if ($event && $approved == 1 && $event->is_recurring == 1) {
                $startDate = Carbon::parse($event->start);
                $endDate = Carbon::parse($event->end);

                $recurrenceEndDate = $startDate->copy()->addMonths(3);

                $i = 1;
                while (true) {
                    $newStart = $startDate->copy()->addWeeks($i);
                    $newEnd = $endDate->copy()->addWeeks($i);

                    if ($newStart->greaterThanOrEqualTo($recurrenceEndDate)) {
                        break;
                    }

                    Event::create([
                        'ulid' => Ulid::generate(),
                        'title' => $event->title,
                        'start' => $newStart,
                        'end' => $newEnd,
                        'purpose' => $event->purpose,
                        'event_department' => $event->event_department,
                        'venue_type' => $event->venue_type,
                        'event_category' => $event->event_category,
                        'event_sub_category' => $event->event_sub_category,
                        'no_of_attendees' => $event->no_of_attendees,
                        'vip_present' => $event->vip_present,
                        'is_recurring' => 0,
                        'event_type' => $event->event_type,
                        'user_id' => $event->user_id,
                        'venue' => $event->venue,
                        'approved' => 1,
                    ]);

                    $i++;
                }
            }
        }
        $this->emit('pageReload'); // Emit the pageReload event
    }

    public function handleEventItemAction($event_id, $ulid, $facilitator_item_id, $approval_level_id, $action_type) {
        #----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        # An item requisition can either be Accepted or Rejected
        # Check if the action is a rejection, '0' represents a rejection action
        $isRejected = 1;
        if($action_type == 1){
            $isRejected = 0;
        }

        # Update the item with the approval or rejection status
        $updateEventItem = EventItem::where(['event_id' => $event_id, 'facilitator_item_id' => $facilitator_item_id])
            ->update(['approved' => $action_type, 'rejected' => $isRejected, 'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))]);

        # If the update was a success
        if($updateEventItem){

            # Initialise the event item management entry array capturing the action type
            $eventItemManagementArray = array(
                'event_ulid' => $ulid,
                'actioned_by' => auth()->user()->id,
                'facilitator_item_id' => $facilitator_item_id,
                'action' => $action_type,
            );

            # If the entry (creation) in the event management table was a success
            if(EventItemsManagement::create($eventItemManagementArray)) {
                # Get the total active items requested for this event
                $totalActiveEventItems = EventItem::where(['event_id' => $event_id, 'active' => 1])->count();

                # Get the total items requested for this event that have been actioned (accepted or rejected)
                $actionedEventItems = EventItemsManagement::where('event_ulid', $ulid)
                    ->groupBy('facilitator_item_id', 'created_at')
                    ->select('facilitator_item_id')
                    ->orderBy('created_at', 'desc')
                    ->get();

                # If the total number of actioned event items equals the total number of active event items, add the facilitator approval in the workflow
                if($actionedEventItems->count() == $totalActiveEventItems) {

                    # Before adding the approval in the workflow, check if there are any rejected items
                    $rejectedItems = 0;
                    foreach($actionedEventItems as $actionedEventItem){
                        $itemActionedStatus = EventItemsManagement::where(['event_ulid' => $ulid, 'facilitator_item_id' => $actionedEventItem->facilitator_item_id])
                            ->latest('created_at')->value('action');
                        if($itemActionedStatus < 1){
                            $rejectedItems = 1;
                        }
                    }

                    # READ THIS!
                    # Select the overall approval status for this level (The Facilitator Approval Level)
                    # The default level is 'Approve' because 'Decline' DOES NOT APPLY due to the fact that "Rejected" items are meant to be 'Revised'
                    # So, if all or a certain item was "Rejected," then the action required from the requester is 'Revise' or edit/modify
                    # Only the 'Approve' status has the 'is_green_light' set to TRUE
                    $approved = 1;
                    $approvalStatus = ApprovalLevelStatus::where([
                        'approval_level_id' => $approval_level_id,
                        'active' => 1,
                        'is_green_light' => 1
                    ])->value('id');

                    # If there were any rejected items (or all), then the approval status will be 'Revise' implying editing is required
                    # Only the 'Revise' status has the 'implies_revise_action' set to TRUE
                    if($rejectedItems){
                        $approved = 0;
                        $approvalStatus = ApprovalLevelStatus::where([
                            'approval_level_id' => $approval_level_id,
                            'active' => 1,
                            'implies_revise_action' => 1
                        ])->value('id');
                    }

                    # Initialise the approval workflow entry array
                    $workflowArray = array(
                        'ulid' => uniqid(), // Generate a unique id
                        'approver_id' => auth()->user()->id,
                        'approval_level_status_id' => $approvalStatus,
                        'request_ulid' => $ulid,
                        'approval_level_id' => $approval_level_id,
                        'action_by' => auth()->user()->id,
                        'approved' => $approved,
                    );

                    # Create a new approval workflow entry for the Facilitator Level
                    # THIS WILL ONLY HAPPEN WHEN ALL REQUESTED ITEMS HAVE BEEN ACTIONED (WHETHER REJECTED OR ACCEPTED)
                    # The other levels are handled by the addToApprovalWorkflow function
                    ApprovalWorkflow::create($workflowArray);
                }
            }
        }
        # Once all is done, emit the pageReload event
        $this->emit('pageReload');
    }

    public function checkEventItemActionStatus($ulid, $facilitator_item_id){
        # 2 means 'Pending'
        $eventItemActionStatus = 2;
        # Check if a facilitator item was actioned (either accepted or rejected), then select the action type and also fetch the user who actioned it.
        $getEventItemActionStatus = EventItemsManagement::where(['facilitator_item_id' => $facilitator_item_id, 'event_ulid' => $ulid])
            ->join('users', 'users.id', '=', 'event_items_management.actioned_by')
            ->latest('event_items_management.created_at')
            ->get(array(
                'users.id as user_id',
                'users.last_name',
                'users.other_names',
                'users.username',
                'event_items_management.action',
            ))
            ->toArray();

        if(!empty($getEventItemActionStatus)){
            $eventItemActionStatus = $getEventItemActionStatus;
        }

        return $eventItemActionStatus;
    }

    public function getAllFacilitatorApprovers($facilitatorId){
        $facilitatorApprovers = FacilitatorApproval::where(['facilitator_approvers.facilitator_id' => $facilitatorId, 'facilitator_approvers.active' => 1])
            ->join('users', 'users.id', '=', 'facilitator_approvers.approver_id')
            ->get(array(
                'users.last_name',
                'users.other_names',
                'users.email',
            ));

        if($facilitatorApprovers->count() > 0){
            return $facilitatorApprovers;
        }else{
            return false;
        }
    }

    public function checkIfUserCanApproveThisVenue($eventUlid){
        $venue = (int) Event::where(['ulid' => $eventUlid])->value('venue');

        $canApproveVenue = VenueApproval::where(['venue_id' => $venue, 'approver_id' => auth()->user()->id, 'active' => 1])->exists();

        if($canApproveVenue){
            return true;
        }else{
            return false;
        }
    }

    public function getAllVenueApprovers($eventUlid){
        $venue = (int) Event::where(['ulid' => $eventUlid])->value('venue');

        $allVenueApprovers = VenueApproval::where(['venue_approvers.venue_id' => $venue, 'venue_approvers.active' => 1])
            ->join('users', 'users.id', '=', 'venue_approvers.approver_id')
            ->get(array(
                'users.last_name',
                'users.other_names',
                'users.email',
            ));

        if($allVenueApprovers->count() > 0){
            return $allVenueApprovers;
        }else{
            return false;
        }
    }


    public function render()
    {
        # To be removed
        /*// Check if HoD has approved
        $hodApprovalLevel = ApprovalLevel::where('level', 'Level 1')->first();

        // Default status is 'Pending'
        $hodApprovalStatus = 'Pending';
        $showProtocol = 'Pending';
        $Finance = 'Pending';
        $Admin = 'Pending';
        $Facilitator ='Pending';
        $Requester = 'Pending';

        $workflows = ApprovalWorkflow::where('request_ulid', $this->eventUlid)->get();

        if ($workflows->count() > 0) {
            foreach ($workflows as $workflow) {
                if ($workflow->approval_level_id === 1) {
                    if ($workflow->approved) {
                        $hodApprovalStatus = 1;
                    } else {
                        $hodApprovalStatus = 0;
                    }
                } elseif ($workflow->approval_level_id === 2) {
                    if ($workflow->approved) {
                        $showProtocol = 1;
                    } else {
                        $showProtocol = 0;
                    }
                } elseif ($workflow->approval_level_id === 3) {
                    if ($workflow->approved) {
                        $Finance = 1;
                    } else {
                        $Finance = 0;
                    }
                } elseif ($workflow->approval_level_id === 4) {
                    if ($workflow->approved) {
                        $Admin = 1;
                    } else {
                        $Admin = 0;
                    }
                } elseif ($workflow->approval_level_id === 5) {
                    if ($workflow->approved) {
                        $Facilitator = 1;
                    } else {
                        $Facilitator = 0;
                    }
                } elseif ($workflow->approval_level_id === 6) {
                    if ($workflow->approved) {
                        $Requester = 1;
                    } else {
                        $Requester = 0;
                    }
                }
            }
        }*/


        // To be removed
        /*return view('livewire.event.event-approval', [
            'hodApprovalStatus' => $hodApprovalStatus,
            'showProtocol' => $showProtocol,
            'Finance' => $Finance,
            'Admin' => $Admin,
            'Facilitator' => $Facilitator,
            'Requester' => $Requester,

        ]);*/
        return view('livewire.event.event-approval', []);
    }

}

