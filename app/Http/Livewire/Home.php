<?php

namespace App\Http\Livewire;

use App\Mail\EventApprovalMail;
use App\Mail\EventApprover;
use App\Mail\EventDeletionMail;
use App\Mail\EventRejectionMail;
use App\Models\ApprovalLevel;
use App\Models\ApprovalLevelStatus;
use App\Models\ApprovalWorkflow;
use App\Models\Approver;
use App\Models\Event;
use App\Models\User;
use App\Models\Venue;
use App\Models\VenueApproval;
use App\Models\VenueArea;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Home extends Component
{
    public $message;
    public $responses = [];

    public $activeTab = 'tab_1', $venues, $venue_areas, $selected_venue, $start_date_time, $end_date_time, $date_validation = '';
    public $filtered_venue_area, $filtered_venue, $filtered_start_date_time, $filtered_end_date_time, $filter_validation = '';
    public $all_my_action_list = [], $user = false;
    public $startDate, $endDate;


    public function mount()
    {
        $this->venues = Venue::where([
                ['venues.active', '=', 1],
                ['venues.is_a_cafeteria', '=', 0],
                ['venues.default_display_managed_venues', '=', 0],
                ['venue_areas.managed_locally', '=', 0]
            ])
            ->join('venue_areas', 'venue_areas.id', '=', 'venues.venue_area')
            ->join('campuses', 'campuses.id', '=', 'venue_areas.campus')
            ->get([
                'venues.id as venue_id',
                'venues.name as venue_name',
                'venues.capacity',
                'venue_areas.name as venue_area_name',
                'campuses.name as campus_name',
            ]);

        $this->venue_areas = VenueArea::where([
                ['venue_areas.active', '=', 1],
                /*['venue_areas.managed_locally', '=', 0]*/
            ])
            ->join('campuses', 'campuses.id', '=', 'venue_areas.campus')
            ->get([
                'venue_areas.id as venue_area_id',
                'venue_areas.name as venue_area_name',
                'campuses.name as campus_name',
            ]);

        # where active = 1, is_a_cafeteria = 0, default_display_managed_venues = 0
        # If no session tab has been set, set tab 1 as the default tab
        if(is_null(session()->get('tabValue'))){
            session()->put('tabValue',$this->activeTab);
        }
        # If session tab has been set to tab 4, select items for My Action List
        if(session()->get('tabValue') == 'tab_3'){
            // Get the authenticated user
            $this->user = auth()->user();

            // User-specific conditions based on roles
            if ($this->user->hasRole('EventsAdmin')) {
                // For EventsAdmin, restrict events to those they can approve
                $venuesEventsAdminCanApprove = VenueApproval::where([
                    'active' => 1,
                    'approver_id' => $this->user->id,
                ])->pluck('venue_id')->toArray();

                $this->all_my_action_list = Event::where(function ($query) use ($venuesEventsAdminCanApprove) {
                    $query->whereIn('venue', $venuesEventsAdminCanApprove);
                })
                ->orWhere(function ($query) {
                    $query->where('user_id', $this->user->id);
                })
                ->join('venues', 'venues.id', '=', 'events.venue')
                ->join('venue_areas', 'venue_areas.id', '=', 'venues.venue_area')
                ->join('departments', 'departments.id', '=', 'events.event_department')
                ->join('users', 'users.id', '=', 'events.user_id')
                ->orderBy('events.created_at', 'desc')
                ->get(
                    [
                        'events.id as event_id',
                        'events.ulid as event_ulid',
                        'events.title',
                        'events.purpose',
                        'events.start',
                        'events.end',
                        'events.created_at',
                        'events.active',
                        'events.approved',
                        'events.no_of_attendees',
                        'venues.name as venue_name',
                        'venues.capacity',
                        'venue_areas.name as venue_area_name',
                        'venue_areas.managed_locally',
                        'departments.dept_name',
                        'users.username',
                        'users.email',
                    ]
                );
            }
            // For Admin, no restrictions are needed
            elseif ($this->user->hasRole('Admin')) {
                $this->all_my_action_list = Event::join('venues', 'venues.id', '=', 'events.venue')
                    ->join('venue_areas', 'venue_areas.id', '=', 'venues.venue_area')
                    ->join('departments', 'departments.id', '=', 'events.event_department')
                    ->join('users', 'users.id', '=', 'events.user_id')
                    ->orderBy('events.created_at', 'desc')
                    ->get(
                        [
                            'events.id as event_id',
                            'events.ulid as event_ulid',
                            'events.title',
                            'events.purpose',
                            'events.start',
                            'events.end',
                            'events.created_at',
                            'events.active',
                            'events.approved',
                            'events.no_of_attendees',
                            'venues.name as venue_name',
                            'venues.capacity',
                            'venue_areas.name as venue_area_name',
                            'venue_areas.managed_locally',
                            'departments.dept_name',
                            'users.username',
                            'users.email',
                        ]
                    );
            }
            // For other users, restrict events to those they created
            else {
                $this->all_my_action_list = Event::where(['events.user_id' => $this->user->id])
                    ->join('venues', 'venues.id', '=', 'events.venue')
                    ->join('venue_areas', 'venue_areas.id', '=', 'venues.venue_area')
                    ->join('departments', 'departments.id', '=', 'events.event_department')
                    ->join('users', 'users.id', '=', 'events.user_id')
                    ->orderBy('events.created_at', 'desc')
                    ->get(
                        [
                            'events.id as event_id',
                            'events.ulid as event_ulid',
                            'events.title',
                            'events.purpose',
                            'events.start',
                            'events.end',
                            'events.created_at',
                            'events.active',
                            'events.approved',
                            'events.no_of_attendees',
                            'venues.name as venue_name',
                            'venues.capacity',
                            'venue_areas.name as venue_area_name',
                            'venue_areas.managed_locally',
                            'departments.dept_name',
                            'users.username',
                            'users.email',
                        ]
                    );
            }
        }
    }
    public function filterEvents()
    {
        $this->user = auth()->user();

        $query = Event::query()
            ->join('venues', 'venues.id', '=', 'events.venue')
            ->join('venue_areas', 'venue_areas.id', '=', 'venues.venue_area')
            ->join('departments', 'departments.id', '=', 'events.event_department')
            ->join('users', 'users.id', '=', 'events.user_id');

        // Apply role-based filters
        if ($this->user->hasRole('EventsAdmin')) {
            $venuesEventsAdminCanApprove = VenueApproval::where([
                'active' => 1,
                'approver_id' => $this->user->id,
            ])->pluck('venue_id')->toArray();

            $query->where(function ($q) use ($venuesEventsAdminCanApprove) {
                $q->whereIn('venue', $venuesEventsAdminCanApprove)
                    ->orWhere('events.user_id', $this->user->id);
            });
        } elseif (!$this->user->hasRole('Admin')) {
            $query->where('events.user_id', $this->user->id);

        }

        // Apply date filters
        if ($this->startDate) {
            $query->where('events.start', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->where('events.start', '<=', $this->endDate);
        }

        $this->all_my_action_list = $query->orderBy('events.created_at', 'desc')->get([
            'events.id as event_id',
            'events.ulid as event_ulid',
            'events.title',
            'events.purpose',
            'events.start',
            'events.end',
            'events.created_at',
            'events.active',
            'events.approved',
            'events.no_of_attendees',
            'venues.name as venue_name',
            'venues.capacity',
            'venue_areas.name as venue_area_name',
            'venue_areas.managed_locally',
            'departments.dept_name',
            'users.username',
            'users.email',
        ]);
        $this->emit('refreshDatatable');
    }
    public function resetFilters()
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->mount();
        $this->emit('refreshDatatable');
    }


    public function render()
    {
        return view('livewire.home');
    }

    public function submit()
    {
        #----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'selected_venue' => 'required',
            'start_date_time' => 'required',
            'end_date_time' => 'required',
        ]);

        # Check if start DateTime is greater than or equal to the end DateTime
        if (Carbon::parse($validatedData['start_date_time'])->greaterThanOrEqualTo(Carbon::parse($validatedData['end_date_time']))) {
            $this->date_validation = 'The start date/time cannot be greater than or equal to the end date/time.';
            return back();
        }else{
            $this->date_validation = '';
        }

        $venueEvents = Event::where(['events.venue' => $validatedData['selected_venue'], 'events.active' => 1])
            ->where(function ($query) use ($validatedData) {
                $query->where('events.start', '<', Carbon::parse($validatedData['end_date_time']))
                    ->where('events.end', '>', Carbon::parse($validatedData['start_date_time']));
            })
            ->join('venues', 'venues.id', '=', 'events.venue')
            ->join('departments', 'departments.id', '=', 'events.event_department')
            ->join('users', 'users.id', '=', 'events.user_id')
            ->get(
                [
                    'events.id as event_id',
                    'events.title',
                    'events.purpose',
                    'events.start',
                    'events.end',
                    'events.created_at',
                    'events.approved',
                    'venues.name as venue_name',
                    'departments.dept_name',
                    'users.username',
                    'users.email',
                ]
            );

        // Store venue availability in the session
        session()->put('venueEvents', $venueEvents);

        // Fetch the venue name and store it in the session
        $venueName = Venue::where('id', $validatedData['selected_venue'])->value('name');
        session()->put('selectedVenue', $venueName);

        // Store start and end date times separately
        session()->put('selectedStartDateTime', date('jS M Y H:i A',strtotime($validatedData['start_date_time'])));
        session()->put('selectedEndDateTime', date('jS M Y H:i A',strtotime($validatedData['end_date_time'])));

        // Redirect back
        return back();
    }

    public function clearVenueAvailabilitySearch(){
        session()->forget(['venueEvents', 'selectedVenue', 'selectedStartDateTime', 'selectedEndDateTime']);
        return back();
    }

    public function filterCalendar()
    {
        #----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));
        $validatedData = $this->validate([
            'filtered_venue_area' => 'max:255',
            'filtered_venue' => 'max:255',
            'filtered_start_date_time' => 'max:255',
            'filtered_end_date_time' => 'max:255',
        ]);

        # Manually check if all fields are empty
        if (empty($validatedData['filtered_venue_area']) &&
            empty($validatedData['filtered_venue']) &&
            empty($validatedData['filtered_start_date_time']) &&
            empty($validatedData['filtered_end_date_time'])){
            $this->filter_validation = 'At least one of the fields must be provided.';
            return back();
        }else{
            $this->filter_validation = '';
        }

        # Check if start DateTime is greater than or equal to the end DateTime
        if(!empty($validatedData['filtered_start_date_time']) && !empty($validatedData['filtered_end_date_time'])) {
            if (Carbon::parse($validatedData['filtered_start_date_time'])->greaterThanOrEqualTo(Carbon::parse($validatedData['filtered_end_date_time']))) {
                $this->filter_validation = 'The start date/time cannot be greater than or equal to the end date/time.';
                return back();
            } else {
                $this->filter_validation = '';
            }
        }

        $appliedCalendarFilters = [];

        if(!empty($validatedData['filtered_venue_area'])){
            $appliedCalendarFilters['filtered_venue_area'] = $validatedData['filtered_venue_area'];
            $filteredVenueAreaName = VenueArea::where('id', $validatedData['filtered_venue_area'])->value('description');
            session()->put('filteredVenueAreaName', $filteredVenueAreaName);
        }

        if(!empty($validatedData['filtered_venue'])){
            $appliedCalendarFilters['filtered_venue'] = $validatedData['filtered_venue'];
            $filteredVenueAreaName = Venue::where('id', $validatedData['filtered_venue'])->value('description');
            session()->put('filteredVenueName', $filteredVenueAreaName);
        }

        if(!empty($validatedData['filtered_start_date_time'])){
            $appliedCalendarFilters['filtered_start_date_time'] = $validatedData['filtered_start_date_time'];
        }

        if(!empty($validatedData['filtered_end_date_time'])){
            $appliedCalendarFilters['filtered_end_date_time'] = $validatedData['filtered_end_date_time'];
        }

        session()->put('appliedCalendarFilters', $appliedCalendarFilters);
        return back();
    }

    public function clearCalendarFilterSearch(){
        session()->forget(['appliedCalendarFilters', 'filteredVenueAreaName', 'filteredVenueName']);
        return back();
    }

    public function skipCalendarFilter(){
        session()->forget(['appliedCalendarFilters', 'filteredVenueAreaName', 'filteredVenueName']);
        return redirect('/dashboard');
    }

    public function actionEvent(Request $request){

        $wasActionPerformed = FALSE;
        $ulid = $request->get('event_ulid');
        $actionType = $request->get('action_type');

        # Approve
        if ($actionType == 1) {
            $actionTypeDescription = 'APPROVED';

            # Get the Admin approval level
            $ApprovalLevel = ApprovalLevel::where(['active' => 1, 'is_admin_approver' => 1])->first();
            # Get its corresponding approval level status
            $approvalLevelStatus = ApprovalLevelStatus::where(['active' => 1, 'approval_level_id' => $ApprovalLevel->id, 'is_green_light' => 1
            ])->first();

            try {
                if (Event::where('ulid', $ulid)->update(['approved' => 1])) {
                    // Create a new 'APPROVED' record in the approval_workflows table
                    ApprovalWorkflow::create([
                        'ulid' => uniqid(),
                        'approver_id' => auth()->user()->id,
                        'approval_level_status_id' => $approvalLevelStatus->id,
                        'request_ulid' => $ulid,
                        'approval_level_id' => $ApprovalLevel->id,
                        'action_by' => auth()->user()->id,
                        'approved' => 1,
                    ]);

                    $wasActionPerformed = TRUE;

                    // Fetch the event and user details
                    $event = Event::where('ulid', $ulid)->first();
                    $user = User::find($event->user_id);

                    // Queue the email notification only if the user exists and is active
                    if ($user && $user->active) {
                        Mail::to($user->email)->queue(new EventApprovalMail($event, $user));
                    }
                }
            } catch (\Exception $e) {
                Log::error('Approval process failed', [
                    'message' => $e->getMessage(),
                    'ulid' => $ulid,
                ]);
            }
        }

        # Decline
        elseif ($actionType == 0){
            $actionTypeDescription = 'DECLINED';

            # Get the Admin approval level
            $ApprovalLevel = ApprovalLevel::where(['active' => 1, 'is_admin_approver' => 1])->first();
            # Get its corresponding approval level status
            $approvalLevelStatus = ApprovalLevelStatus::where(['active' => 1, 'approval_level_id' => $ApprovalLevel->id, 'implies_rejection' => 1])->first();

            # Set active to false, this will clear the way for other events to be scheduled in the same time slot
            try {
                if (Event::where('ulid', $ulid)->update(['active' => 0])) {

                    // Create a new 'DECLINED' record in the approval_workflows table
                    ApprovalWorkflow::create([
                        'ulid' => uniqid(),
                        'approver_id' => auth()->user()->id,
                        'approval_level_status_id' => $approvalLevelStatus->id,
                        'request_ulid' => $ulid,
                        'approval_level_id' => $ApprovalLevel->id,
                        'action_by' => auth()->user()->id,
                        'approved' => 0,
                    ]);

                    $wasActionPerformed = TRUE;
                    // Fetch event and associated user
                    $event = Event::where('ulid', $ulid)->first();
                    if ($event && $event->user && $event->user->active) {
                        Mail::to($event->user->email)->queue(new EventRejectionMail($event));
                    }
                }
            }
            catch (\Exception $e) {
                Log::error('Approval process failed', [
                    'message' => $e->getMessage(),
                    'ulid' => $ulid,
                ]);
            }
        }
        # Delete
        else{
            $actionTypeDescription = 'DELETED';
            # If it's just a deletion, simply set active to false
            try {
                if (Event::where('ulid', $ulid)->update(['active' => 0])) {
                    $wasActionPerformed = TRUE;
                    // Fetch the event and user details
                    $event = Event::where('ulid', $ulid)->first();
                    if ($event) {
                        $user = User::find($event->user_id);
                        // Only send email if the user is active
                        if ($user && $user->active) {
                            Mail::to($user->email)->queue(new EventDeletionMail($event));
                        }
                    }
                }
            }
            catch (\Exception $e) {
                Log::error('Deletion process failed', [
                    'message' => $e->getMessage(),
                    'ulid' => $ulid,
                ]);
            }
        }

        if($wasActionPerformed){
            return response()->json(['success' => true, 'message' => 'Event '.$actionTypeDescription.' successfully.']);
        } else{
            return response()->json(['success' => false, 'message' => 'An error occurred.']);
        }
    }

    public function checkIfEventWasDeclined($ulid){
        # If an entry exists in the approval_workflows table with the request_ulid = $ulid and approved = 0, then the event was declined
        # The approval level doesn't matter, as long as the event was declined
        if(ApprovalWorkflow::where('request_ulid', $ulid)->where('approved', 0)->exists()){
            return true;
        } else{
            return false;
        }
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        session()->put('tabValue',$tab);
        return redirect()->to('/home');
    }
}
