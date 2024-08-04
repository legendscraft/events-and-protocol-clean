<?php

namespace App\Http\Livewire\Event;

use App\Jobs\ApproverEmailNotification;
use App\Models\ApprovalLevel;
use App\Models\ApprovalWorkflow;
use App\Models\Approver;
use App\Models\Event;
use App\Models\EventItem;
use App\Models\EventItemsManagement;
use App\Models\FacilitatorApproval;
use App\Models\UserDepartment;
use App\Models\Venue;
use App\Traits\NotificationForApprovals;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use App\Models\ApprovalLevelStatus;

class EventApproval extends Component
{
    use NotificationForApprovals;
    public $eventId, $eventUlid, $approvalWorkflows, $approvalLevelsForThisDepartment, $approvalLevelStatuses = [], $approvalLevels, $eventDetails, $eventFacilitationDetails, $eventCharges, $eventTypeAndVenue, $eventDate, $sharableEvents, $eventDepartment;
    public $facilitatorsUserCanApprove, $facilitatorItemsUserCanApprove;

    protected $listeners = ['refresh' => '$refresh'];
    public function mount($ulid)
    {
        $this->eventUlid = $ulid;
        $this->eventId = Event::where(['ulid' => $ulid, 'active' => 1])->value('id');
        if (is_null($this->eventId)) {
            return redirect()->to('/dashboard');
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

        # Begin SKIP FACILITATOR APPROVAL if no facilitators selected ---------------------------------------------------------
        # Get the approval level that is a 'Facilitator Approver' level
        $facilitatorApproverID = ApprovalLevel::where(['is_facilitator_approver' => 1, 'active' => 1])->value('id');
        if(!is_null($facilitatorApproverID)){
            # Check in the Workflow if this approval level already exists - for this event request
            $doesThisApprovalExist = ApprovalWorkflow::where(['approval_level_id' => $facilitatorApproverID, 'request_ulid' => $this->eventUlid])->exists();
            if(!$doesThisApprovalExist){
                # Get all the facilitators selected for this event
                $eventFacilitators = DB::table('event_facilitators')->where(['active' => 1, 'event_id' => $this->eventId])->get();
                # Get the 'approval' level status that implies skip a given level
                $skipLevelStatusID = ApprovalLevelStatus::where(['implies_skip_level' => 1, 'active' => 1])->value('id');
                # If there are event facilitators selected for this event
                if($eventFacilitators->count() > 0){
                    # Initialise the event facilitators items count
                    $eventFacilitatorItems = 0;
                    # For each event facilitator selected
                    foreach($eventFacilitators as $eventFacilitator){
                        # Check if there's any whose item has been selected (added to cart) for this event
                        if(DB::table('event_items')->where(['active' => 1, 'event_id' => $this->eventId, 'facilitator_id' => $eventFacilitator->facilitator_id])->exists()){
                            # If there is, increase the count
                            $eventFacilitatorItems = 1;
                        }
                    }
                    # If for each facilitator, there are no facilitator items selected (added to cart) for this event, SKIP THE FACILITATOR APPROVAL LEVEL
                    # ====================================================================================================================================
                    if($eventFacilitatorItems == 0){
                        // Create a new record in the approval_workflows table
                        ApprovalWorkflow::create([
                            'ulid' => uniqid(), // Generate a unique id
                            'approver_id' => Event::where('ulid', $ulid)->value('user_id'),
                            'approval_level_status_id' => $skipLevelStatusID,
                            'request_ulid' => $ulid,
                            'approval_level_id' => $facilitatorApproverID,
                            'action_by' => Event::where('ulid', $ulid)->value('user_id'),
                            'approved' => 1,
                        ]);
                    }
                }else{
                    # If there are no facilitators selected for this event, SKIP THE FACILITATOR APPROVAL LEVEL
                    # ==========================================================================================
                    // Create a new record in the approval_workflows table
                    ApprovalWorkflow::create([
                        'ulid' => uniqid(), // Generate a unique id
                        'approver_id' => Event::where('ulid', $ulid)->value('user_id'),
                        'approval_level_status_id' => $skipLevelStatusID,
                        'request_ulid' => $ulid,
                        'approval_level_id' => $facilitatorApproverID,
                        'action_by' => Event::where('ulid', $ulid)->value('user_id'),
                        'approved' => 1,
                    ]);
                }
            }
        }
        # End SKIP FACILITATOR APPROVAL if no facilitators selected ---------------------------------------------------------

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

        $this->facilitatorItemsUserCanApprove = EventItem::where(['event_items.event_id' => $this->eventId, 'event_items.active' => 1])
            ->whereIn('facilitators.id', $facilitatorIds)
            ->join('facilitator_items','facilitator_items.id','=','event_items.facilitator_item_id')
            ->join('facilitators','facilitators.id','=','facilitator_items.facilitator_id')
            ->select(array(
                'facilitator_items.id as item_id',
                'facilitators.name as name',
                'facilitator_items.name as item_name',
                'facilitator_items.is_sharable as is_sharable',
                'event_items.units as units',
                'event_items.approved as accepted',
                'event_items.charges as charges',
            ))->get();

        // dd($this->facilitatorItemsUserCanApprove);

        # $this->approvalLevelsForThisDepartment = Approver::where(['active' => 1, 'department_id' => $this->eventDepartment])->groupby('department_id', 'approval_level_id')->distinct()->select('department_id', 'approval_level_id')->get();
        /*foreach($this->approvalLevelsForThisDepartment as $approvalLevelForThisDepartment){
        }*/
        # dd($this->approvalLevels );
        # dd($this->approvalLevelsForThisDepartment);
    }

    public static function getLocallyManagedVenues($eventVenueID, $eventVenueAreaID){
        $doesVenueExist = Venue::where(['id' => $eventVenueID, 'default_display_managed_venues' => 1])->first();
        if(!is_null($doesVenueExist)){
            $venues = Venue::where(['venue_area' => $eventVenueAreaID, 'active' => 1, 'default_display_managed_venues' => 0])->get();
            return $venues;
        }
        return false;
    }

    public static function getDepartmentApproversAtAGivenLevel($approvalLevel, $department){
        # Check if there exists approvers at this level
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

    public static function getApprovalWorkflowForThisLevel($requestUlid, $approvalLevel){
        # Check for this event request, and at this level, there exists a record in the workflow
        if(ApprovalWorkflow::where(['request_ulid' => $requestUlid, 'approval_level_id' => $approvalLevel])->exists()){
            # Find the action taken and the person 'responsible'
            $actionByAtThisLevel = ApprovalWorkflow::where(['approval_workflows.request_ulid' => $requestUlid, 'approval_workflows.approval_level_id' => $approvalLevel])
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
                ));
            return $actionByAtThisLevel;
        }else{
            return false;
        }
    }

    public static function checkIfApprovalWorkflowLevelIsNextInLine($requestUlid, $department, $approvalLevel){
        # Get all active approval levels for the given department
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
            $departmentApprovalLevelsByPosition = ApprovalLevel::whereIn('id', $allApprovalLevelsInDepartment)->orderBy('position','ASC')->get()->toArray();
            $allApprovalLevelsInDepartmentByPosition = [];
            foreach($departmentApprovalLevelsByPosition as $departmentApprovalLevelByPosition){
                $allApprovalLevelsInDepartmentByPosition[] = $departmentApprovalLevelByPosition['id'];
                $appApprovalLevelsInQueue[] = $departmentApprovalLevelByPosition['id'];
            }

            # Check if the current approval level is in the $allApprovalLevelsInDepartmentByPosition array
            if(in_array($approvalLevel, $allApprovalLevelsInDepartmentByPosition)){
                # If there's nothing about this request in the workflow...
                if(!ApprovalWorkflow::where('request_ulid', $requestUlid)->exists()){
                    # ...the approval level in the first position should be the current approval level...
                    $currentApprovalLevel = $allApprovalLevelsInDepartmentByPosition[0];
                }else{
                    # ...first, check that there's no 'Decline' action in the workflow...
                    if(!ApprovalWorkflow::where(['request_ulid' => $requestUlid, 'approved' => 0])->exists()){
                        # ...then get all approval levels in the workflow...
                        $approvalLevelsInTheWorkflow = ApprovalWorkflow::where(['request_ulid' => $requestUlid])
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
                            if(!empty($difference) || !is_null($difference)){
                                $currentApprovalLevel = $difference[0];
                            }
                        }
                    }
                }
            }
        }

        if($currentApprovalLevel == $approvalLevel){
            $isLevelNextInLineInTheWorkflow = 1;
        }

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
            Event::where('events.ulid', $ulid)->update(array('approved' => 1));
        }

        # $this->emitSelf('refresh');
        $this->emit('pageReload'); // Emit the pageReload event
    }

    public function handleEventItemAction($event_id, $ulid, $facilitator_item_id, $approval_level_id, $action_type) {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        // Determine if the action is a rejection
        $isRejected = ($action_type == 0); // '0' represents a rejection action

        // Update the item with the approval or rejection status
        if(EventItem::where(['event_id' => $event_id, 'facilitator_item_id' => $facilitator_item_id])
            ->update(['approved' => $action_type, 'rejected' => $isRejected ? 1 : 0, 'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))])) {

            $eventItemManagementArray = array(
                'event_ulid' => $ulid,
                'actioned_by' => auth()->user()->id,
                'facilitator_item_id' => $facilitator_item_id,
                'action' => $action_type,
            );

            if(EventItemsManagement::create($eventItemManagementArray)) {
                $totalActiveEventItems = EventItem::where(['event_id' => $event_id, 'active' => 1])->count();
                $actionedEventItems = EventItemsManagement::where('event_ulid', $ulid)
                    ->groupBy('event_ulid', 'facilitator_item_id')
                    ->distinct()
                    ->select('event_ulid', 'facilitator_item_id')
                    ->get();

                // If the total number of actioned event items equals the total number of event items, add the facilitator approval in the workflow
                if($actionedEventItems->count() == $totalActiveEventItems && !$isRejected) {
                    $approvalStatus = ApprovalLevelStatus::where([
                        'approval_level_id' => $approval_level_id,
                        'active' => 1,
                        'is_green_light' => 1
                    ])->value('id');

                    $workflowArray = array(
                        'ulid' => uniqid(), // Generate a unique id
                        'approver_id' => auth()->user()->id,
                        'approval_level_status_id' => $approvalStatus,
                        'request_ulid' => $ulid,
                        'approval_level_id' => $approval_level_id,
                        'action_by' => auth()->user()->id,
                        'approved' => 1,
                    );

                    ApprovalWorkflow::create($workflowArray);
                }
            }
        }

        $this->emit('pageReload'); // Emit the pageReload event
    }

    public function checkEventItemActionStatus($ulid, $facilitator_item_id){
        $eventItemActionStatus = 2;
        if(EventItemsManagement::where(['facilitator_item_id' => $facilitator_item_id, 'event_ulid' => $ulid])->exists()){
            $eventItemActionStatus = EventItemsManagement::where(['facilitator_item_id' => $facilitator_item_id, 'event_ulid' => $ulid])
                ->join('users', 'users.id', '=', 'event_items_management.actioned_by')
                ->get(array(
                    'users.id as user_id',
                    'users.last_name',
                    'users.other_names',
                    'users.username',
                    'event_items_management.action',
                ))->toArray();
        }
        if(empty($eventItemActionStatus)){
            $eventItemActionStatus = 2;
        }
        return $eventItemActionStatus;
    }

    /*public function approve($ulid, $approval_level_id)
    {
        // dd($approval_level_id);
        // Get the current user's id
        $approver_id = auth()->user()->id;

        // Create a new record in the approval_workflows table
        ApprovalWorkflow::create([
            'ulid' => uniqid(), // Generate a unique id
            'approver_id' => $approver_id,
            'approval_level_status_id' => 2,
            'request_ulid' => $ulid,
            'approval_level_id' => $approval_level_id,
            'action_by' => auth()->user()->id,
            'approved' => 1, // Set approved to true
        ]);

        if($approval_level_id == 6){
            Event::where('events.ulid', $ulid)->update(array('approved' => 1));
        }

        $this->emitSelf('refresh');
    }*/

    /*public function decline($ulid, $approval_level_id)
    {
        // Get the current user's id
        $approver_id = auth()->user()->id;

        // Create a new record in the approval_workflows table
        ApprovalWorkflow::create([
            'ulid' => uniqid(), // Generate a unique id
            'approver_id' => $approver_id,
            'approval_level_status_id' => 2,
            'request_ulid' => $ulid,
            'approval_level_id' => $approval_level_id,
            'action_by' => auth()->user()->id,
            'approved' => 0, // Set approved to false
        ]);

        $this->emitSelf('refresh');
    }*/

    public function render()
    {
        // Check if HoD has approved
        $hodApprovalLevel = ApprovalLevel::where('level', 'Level 1')->first();
        // dd($hodApprovalLevel);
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
        }

//        dd($hodApprovalStatus, $showProtocol,$Finance, $Admin, $Facilitator, $Requester);

        return view('livewire.event.event-approval', [
            'hodApprovalStatus' => $hodApprovalStatus,
            'showProtocol' => $showProtocol,
            'Finance' => $Finance,
            'Admin' => $Admin,
            'Facilitator' => $Facilitator,
            'Requester' => $Requester,

        ]);
    }

}

