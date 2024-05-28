<?php

namespace App\Http\Livewire\Event;

use App\Models\ApprovalLevel;
use App\Models\ApprovalWorkflow;
use App\Models\Event;
use App\Models\UserDepartment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use App\Models\ApprovalLevelStatus;

class EventApproval extends Component
{
    public $eventId, $eventUlid, $approvalWorkflows, $approvalLevelStatuses = [], $approvalLevels, $eventDetails, $eventFacilitationDetails, $eventCharges, $eventTypeAndVenue, $eventDate, $sharableEvents;

    protected $listeners = ['refresh' => '$refresh'] ;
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
            ->join('event_categories', 'event_categories.id', '=', 'event_sub_categories.event_category_id')
            ->join('event_types', 'event_types.id', '=', 'events.event_type')
            ->join('venues', 'venues.id', '=', 'events.venue')
            // ->leftJoin('venue_charges', 'venue_charges.venue_id', '=', 'venues.id')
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
                // 'venue_charges.charges as charges',
                'campuses.name as campus_name',
                'event_sub_categories.name as event_sub_category_name',
                'event_categories.name as event_category_name',
                'event_types.name as event_type_name',
                'venues.name as venue_name',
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
        $this->approvalLevels = ApprovalLevel::where('active', 1)->orderBy('position','asc')->get();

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

        /*$this->eventFacilitationDetails = Event::where('events.ulid', $ulid)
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

            ))->get();*/

        $this->eventFacilitationDetails = DB::table('event_items')->where('event_items.event_id', $this->eventId)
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
        # dd($this->eventFacilitationDetails);

        $this->eventDate = Event::where(['ulid' => $ulid, 'active' => 1])->value('end');
        $dateOnly = date('Y-m-d', strtotime( $this->eventDate));

        $this->sharableEvents = DB::table('events')
            ->whereDate('events.start', '>=', DB::raw("DATE_SUB('$dateOnly', INTERVAL 1 DAY)"))
            ->whereDate('events.start', '<=', DB::raw("DATE_ADD('$dateOnly', INTERVAL 1 DAY)"))
            ->where('events.approved', 1)
            ->where('facilitator_items.is_sharable', 1)
            ->join('event_items','event_items.event_id','=','events.id')
            ->join('facilitator_items','facilitator_items.id','=','event_items.facilitator_item_id')
            ->get();
        // dd($events);
    }

    public function approve($ulid, $approval_level_id)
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
    }

    public function decline($ulid, $approval_level_id)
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
    }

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
