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
    public $eventId, $eventUlid, $approvalLevelStatuses, $eventDetails, $eventFacilitationDetails,$showProtocol,$Finance,$Requester;
    public function mount($ulid)
    {
        $this->eventUlid = $ulid;
        $this->eventId = Event::where(['ulid' => $ulid, 'active' => 1])->value('id');
        if (is_null($this->eventId)) {
            return redirect()->to('/dashboard');
        }

        $this->eventDetails = Event::where('events.ulid', $ulid)
            ->join('departments', 'departments.id', '=', 'events.event_department')
            ->join('venue_types', 'venue_types.id', '=', 'events.venue_type')
            ->join('campuses', 'campuses.id', '=', 'venue_types.campus')
            ->join('event_sub_categories', 'event_sub_categories.id', '=', 'events.event_sub_category')
            ->join('event_categories', 'event_categories.id', '=', 'event_sub_categories.event_category_id')
            ->join('event_types', 'event_types.id', '=', 'events.event_type')
            ->join('venues', 'venues.id', '=', 'events.venue')
            ->leftJoin('venue_charges', 'venue_charges.venue_id', '=', 'venues.id')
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
                'venue_charges.charges as charges',
                'campuses.name as campus_name',
                'event_sub_categories.name as event_sub_category_name',
                'event_categories.name as event_category_name',
                'event_types.name as event_type_name',
                'venues.name as venue_name',
                DB::raw("CONCAT(users.other_names,' ',users.last_name) AS created_by"),
            ))->get();

        $this->approvalLevelStatuses = ApprovalLevelStatus::where('active', 1)->get();

        $this->eventFacilitationDetails = Event::where('events.ulid', $ulid)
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
    }

    public function approve($ulid)
    {
        // Get the current user's id
        $approver_id = auth()->user()->id;

        // Get the approval level id
        $approval_level_id = ApprovalLevel::where('level', 'Level 1')->first()->id;

        // Create a new record in the approval_workflows table
        ApprovalWorkflow::create([
            'ulid' => uniqid(), // Generate a unique id
            'approver_id' => $approver_id,
            'approval_level_status_id' => 1,
            'request_ulid' => $ulid,
            'approval_level_id' => $approval_level_id,
            'approved' => 1, // Set approved to true
        ]);
    }

    public function decline($ulid)
    {
        // Get the current user's id
        $approver_id = auth()->user()->id;

        // Get the approval level id
        $approval_level_id = ApprovalLevel::where('level', 'Level 1')->first()->id;

        // Create a new record in the approval_workflows table
        ApprovalWorkflow::create([
            'ulid' => uniqid(), // Generate a unique id
            'approver_id' => $approver_id,
            'approval_level_status_id' => 2,
            'request_ulid' => $ulid,
            'approval_level_id' => $approval_level_id,
            'approved' => 0, // Set approved to false
        ]);
    }

    public function render()
    {
        // Check if HoD has approved
        $hodApprovalLevel = ApprovalLevel::where('level', 'Level 1')->first();
        $hodApprovalWorkflow = ApprovalWorkflow::where('approval_level_id', $hodApprovalLevel->id)
            ->where('request_ulid', $this->eventUlid)
            ->first();
        // dd($hodApprovalLevel);
        // Default status is 'Pending'
        $hodApprovalStatus = 'Pending';

        if ($hodApprovalWorkflow) {

            if ($hodApprovalWorkflow->approved) {
                $hodApprovalStatus = 1;
            } else {
                $hodApprovalStatus = 0;
            }
        }

        // Check if HoD has approved to show the next level (Protocol)
        $showProtocol = $hodApprovalStatus === 1;
        $Finance = $showProtocol === 1;
        $Admin = $Finance === 1;
        $Facilitator = $Admin === 1;
        $Requester = $Facilitator === 1;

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
