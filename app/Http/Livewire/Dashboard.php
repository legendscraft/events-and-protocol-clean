<?php

namespace App\Http\Livewire;

use App\Models\EventGuest;
use App\Models\FileUpload;
use DateTime;
use Carbon\Carbon;
use App\Models\Event;
use App\Models\Venue;
use App\Models\Campus;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\EventType;
use App\Models\VenueArea;
use App\Models\VenueType;
use App\Models\Facilitator;
use Illuminate\Http\Request;
use App\Models\EventCategory;
use App\Models\FacilitatorItem;
use Symfony\Component\Uid\Ulid;
use App\Models\EventSubCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Dashboard extends Component
{
    public $eventId,$event, $title, $purpose, $venue, $vip_present, $no_of_attendees, $event_facilitator;
    public function mount(Request $request){
        $this->eventId = Event::where('active', 1)->value('id');
        if ($this->eventId) {
            $this->event = Event::findOrFail($this->eventId);
        }
        if($request->ajax()) {
            # ================== Begin Check if Calendar Filter was Applied ==================
            if (session()->has('appliedCalendarFilters')) {
                // Base conditions
                $where = [
                    ['events.approved', '=', 1],
                    ['events.active', '=', 1],
                ];

                // Loop through applied filters
                foreach (session()->get('appliedCalendarFilters') as $key => $value) {
                    switch ($key) {
                        case 'filtered_end_date_time':
                            $where[] = ['events.start', '<', \Illuminate\Support\Carbon::parse($value)];
                            break;

                        case 'filtered_start_date_time':
                            $where[] = ['events.end', '>', \Illuminate\Support\Carbon::parse($value)];
                            break;

                        case 'filtered_venue_area':
                            $where[] = ['venue_areas.id', '=', $value];
                            break;

                        case 'filtered_venue':
                            $where[] = ['events.venue', '=', $value];
                            break;
                    }
                }

                $data = Event::where($where)
                    ->join('venues', 'events.venue', '=', 'venues.id')
                    ->join('venue_areas', 'venue_areas.id', '=', 'venues.venue_area')
                    ->join('departments', 'departments.id', '=', 'events.event_department')
                    ->join('event_types', 'event_types.id', '=', 'events.event_type')
                    ->join('users', 'users.id', '=', 'events.user_id')
                    ->join('event_categories', 'event_categories.id', '=', 'events.event_category')
                    ->join('event_sub_categories', 'event_sub_categories.id', '=', 'events.event_sub_category')
                    ->join('venue_types', 'venue_types.id', '=', 'events.venue_type')
                    ->get([
                        'events.id',
                        'events.title',
                        'events.purpose',
                        'events.start',
                        'events.end',
                        'events.venue',
                        'events.no_of_attendees',
                        'events.vip_present',
                        'events.created_at',
                        'venues.venue_area',
                        'venues.name as venue_name',
                        'venue_areas.name as venue_area_name',
                        'departments.dept_name as event_department_name',
                        'event_types.name as event_type_name',
                        DB::raw("CONCAT(users.other_names, ' ', users.last_name) as user_name"),
                        'event_categories.name as event_category_name',
                        'event_sub_categories.name as event_sub_category_name',
                        'venue_types.name as venue_type_name'

                    ]);
            }
            # ================== End Check if Calendar Filter was Applied ==================
            else{
                $data = Event::where(['events.approved' => 1, 'events.active' => 1])
                    ->join('venues', 'events.venue', '=', 'venues.id')
                    ->join('venue_areas', 'venue_areas.id', '=', 'venues.venue_area')
                    ->join('departments', 'departments.id', '=', 'events.event_department')
                    ->join('event_types', 'event_types.id', '=', 'events.event_type')
                    ->join('users', 'users.id', '=', 'events.user_id')
                    ->join('event_categories', 'event_categories.id', '=', 'events.event_category')
                    ->join('event_sub_categories', 'event_sub_categories.id', '=', 'events.event_sub_category')
                    ->join('venue_types', 'venue_types.id', '=', 'events.venue_type')
                    ->get([
                        'events.id',
                        'events.title',
                        'events.purpose',
                        'events.start',
                        'events.end',
                        'events.venue',
                        'events.no_of_attendees',
                        'events.vip_present',
                        'events.created_at',
                        'venues.venue_area',
                        'venues.name as venue_name',
                        'venue_areas.name as venue_area_name',
                        'departments.dept_name as event_department_name',
                        'event_types.name as event_type_name',
                        DB::raw("CONCAT(users.other_names, ' ', users.last_name) as user_name"),
                        'event_categories.name as event_category_name',
                        'event_sub_categories.name as event_sub_category_name',
                        'venue_types.name as venue_type_name'

                    ]);
            }

            return response()->json($data);
        }
    }

    public function ajax(Request $request)
    {
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        switch ($request->type) {
            case 'add':
                /* -----------------Begin Validation Checks----------------- */
                // if(empty($request->campus)){ return response()->json(["error" => true, "message" => "Error: Campus is a required field"]); }
                // if(empty($request->venue_type)){ return response()->json(["error" => true, "message" => "Error: Event Location is a required field"]); }
                // if(empty($request->venue_area)){ return response()->json(["error" => true, "message" => "Error: Venue Area is a required field"]); }
                if(empty($request->venue)){ return response()->json(["error" => true, "message" => "Error: Venue is a required field"]); }
                if(empty($request->event_category)){ return response()->json(["error" => true, "message" => "Error: Event Category is a required field"]); }
                if(empty($request->event_sub_category)){ return response()->json(["error" => true, "message" => "Error: Event Subcategory is a required field"]); }
                // if(empty($request->event_type)){ return response()->json(["error" => true, "message" => "Error: Event Timing is a required field"]); }
                if(empty($request->event_owning_department)){ return response()->json(["error" => true, "message" => "Error: Event Owning Department is a required field"]); }
                if(empty($request->title)){ return response()->json(["error" => true, "message" => "Error: Event Name is a required field"]); }
                if(empty($request->end)){ return response()->json(["error" => true, "message" => "Error: Event End Date and Time is a required field"]); }
                if(empty($request->no_of_attendees_value)){ return response()->json(["error" => true, "message" => "Error: Please provide the number of attendees"]); }
                if($request->no_of_attendees_value > $request->selected_venue_capacity_value){ return response()->json(["error" => true, "message" => "Error: The event attendees exceed the selected venue capacity"]); }
                /* -----------------End Validation Checks----------------- */


                $selectedVenue = Venue::findOrFail($request->venue);

                if ($selectedVenue->min_booking_hours > 0) {
                    $minBookingStartTime = Carbon::now()->addHours($selectedVenue->min_booking_hours);
                    $eventStartTime = Carbon::parse($request->start);
                    $maxBookingStartTime = $eventStartTime->subHours($selectedVenue->min_booking_hours);

                    if (Carbon::now()->gt($maxBookingStartTime)) {

                        return response()->json([
                            "error" => true,
                            "message" => "Error: You cannot create an event with this venue less than {$selectedVenue->min_booking_hours} hours before the event start time. Pick another venue or adjust your timing"
                        ]);
                    }
                }

                try {

                    $start = new DateTime($request->start);
                    $end = new DateTime($request->end);
                    $venue = (int) $request->venue;
                    $title = $request->title;
                    $today = new DateTime();

                    /* Begin Check for Start and End Time Conflict */
                    if ($today > $start) {
                        return response()->json(["error" => true, "message" => "Error: Start date must be in the future"]);
                    }

                    $interval = $end->diff($start);

                    if ($start > $end) {
                        return response()->json(["error" => true, "message" => "Error: Start date is greater than End date"]);
                    }

                    if ($start == $end) {
                        return response()->json(["error" => true, "message" => "Error: Start and End dates are equal"]);
                    }

                    $diffInMinutes = ($interval->days * 24 * 60) + ($interval->h * 60) + $interval->i;

                    if ($request->event_type == 1 && $diffInMinutes < 240) {
                        return response()->json(["error" => true, "message" => "Error: You selected 'Full Day' but your event duration is LESS THAN 4 hours"]);
                    }

                    if ($request->event_type == 2 && $diffInMinutes >= 240) {
                        return response()->json(["error" => true, "message" => "Error: You selected 'Half Day' but your event duration is MORE THAN 4 hours"]);
                    }
                    /* End Check for Start and End Time Conflict */

                    /*Begin - REDESIGNED Check for conflicting events*/
                    $conflictFeedback = '';

                    # Check for any overlapping event
                    $overlappingEvent = Event::where(['active' => 1, 'venue' => $venue])
                        ->where('start', '<', Carbon::parse($end)->toDateTimeString()) // Existing event starts before new event ends
                        ->where('end', '>', Carbon::parse($start)->toDateTimeString()) // Existing event ends after new event starts
                        ->first();

                    if ($overlappingEvent) {
                        $conflictFeedback = 'Failed! Your request overlaps with an existing request: ' .
                            strtoupper($overlappingEvent->title) . ', STARTS: ' .
                            $overlappingEvent->start . ', ENDS: ' . $overlappingEvent->end .
                            ' at the same venue';

                        Log::debug($conflictFeedback);
                        return response()->json(['error' => true, 'type' => 'overlap', 'message' => $conflictFeedback]);
                    }

                    /*End - REDESIGNED Check for conflicting events*/


                    /* Begin Check for Events Occurring at the Same Venue & Time */
                    # BEGIN COMMENTED - LKASERA (2025-02-11)
                    /*$venueArea = $selectedVenue->venueArea;

                    if ($venueArea->managed_locally == 1) {
                        Log::debug('Venue is managed locally, skipping conflict check');
                    } else {
                        Log::debug('Parsed date and time for event', [
                            'start' => $start,
                            'end' => $end,
                            'today' => $today
                        ]);

                        $venueRequests = Event::where(function ($query) use ($venue, $start, $end) {
                            $query->where('venue', $venue)
                                  ->where(function ($query) use ($start, $end) {
                                      $query->whereBetween('start', [$start, $end])
                                            ->orWhereBetween('end', [$start, $end])
                                            ->orWhere(function ($query) use ($start, $end) {
                                                $query->where('start', '<=', $start)
                                                      ->where('end', '>=', $end);
                                            });
                                  });
                        })
                        ->where(function ($query) {
                            $query->where('approved', 0)
                                  ->orWhere('active', 0);
                        })
                        ->get();


                        foreach ($venueRequests as $venueRequest) {
                            $existing_event_start_time = new DateTime($venueRequest->start);
                            $existing_event_end_time = new DateTime($venueRequest->end);


                            if (($start < $existing_event_start_time && $end > $existing_event_end_time) ||
                                ($start > $existing_event_start_time && $end < $existing_event_end_time) ||
                                ($start == $existing_event_start_time && $end == $existing_event_end_time) ||
                                ($start >= $existing_event_start_time && $start <= $existing_event_end_time) ||
                                ($end >= $existing_event_start_time && $end <= $existing_event_end_time)) {
                                Log::debug('Conflict found: Event timings overlap with existing request', [
                                    'existing_event' => $venueRequest->title,
                                ]);

                                return response()->json(['error'=>true,'type'=>'overlap','message' => 'Failed! Your request overlaps with an existing request: ' . strtoupper($venueRequest->title) . ', STARTS: ' . $venueRequest->start . ', ENDS: ' . $venueRequest->end . ' at the same venue']);
                            }
                        }

                        Log::debug('No conflicts found, proceeding to create event');
                    }*/
                    # END COMMENTED - LKASERA (2025-02-11)

                    // This check is already being handled by the $exactMatchEvent logic
                    $existingRequest = Event::where([
                        ['title', '=', $title],
                        ['start', '=', $start],
                        ['venue', '=', $venue],
                        ['active', '=', 1]
                    ])->first();

                    if (!is_null($existingRequest)) {

                        return response()->json(['message' => 'Seems like this event request has already been created.']);
                    }
                    /* End Check for Events Occurring at the Same Venue & Time */

                    // Event creation
                    $venueModel = Venue::with('VenueArea')->findOrFail($request->venue);
                    $venueTypeId = $venueModel->VenueArea ? $venueModel->VenueArea->venue_type : null;

                    $event = Event::create([
                        'ulid' => Ulid::generate(),
                        'title' => $request->title,
                        'start' => Carbon::parse($request->start),
                        'end' => Carbon::parse($request->end),
                        'purpose' => $request->purpose,
                        'event_department' => $request->event_owning_department,
                        'venue_type' => $venueTypeId,
                        'event_category' => $request->event_category,
                        'event_sub_category' => $request->event_sub_category,
                        'no_of_attendees' => $request->no_of_attendees_value,
                        'vip_present' => (int) $request->vip_present,
                        'is_recurring' => (int) $request->is_recurring,
                        'event_type' => ($end->diff($start)->days * 24 * 60 + $end->diff($start)->h * 60 + $end->diff($start)->i) > 240 ? 1 : 2,
                        'user_id' => auth()->user()->id,
                        'venue' => $request->venue,
                        'approved' => FALSE,
                    ]);


                    if (session()->has('registeredFacilitator')) {
                        $registeredFacilitators = session()->get('registeredFacilitator');

                        foreach ($registeredFacilitators as $registeredFacilitator) {
                            DB::table('event_facilitators')->insert([
                                'event_id' => $event->id,
                                'facilitator_id' => $registeredFacilitator,
                                'created_by' => auth()->user()->id,
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now()
                            ]);

                        }
                        # If the venue does not require approval, create the event on the calendar
                        if(Venue::where('id', $request->venue)->value('requires_approval') == 0) {
                            Event::where('id', $event->id)->update(['approved' => TRUE]);
                        }
                        session()->forget('registeredFacilitator');
                    }
                    # If the event requires no facilitators and uses a venue that requires no approval, automatically create it on the calendar by setting 'approved = TRUE'
                    else{
                        # Set approved to TRUE
                        if(Venue::where('id', $request->venue)->value('requires_approval') == 0){
                            Event::where('id', $event->id)->update(['approved' => TRUE]);
                            if ($event->is_recurring) {
                                $startDate = Carbon::parse($event->start);
                                $endDate = Carbon::parse($event->end);

                                $recurrenceEndDate = $startDate->copy()->addMonths(3);
                                $venueModel = Venue::with('VenueArea')->findOrFail($request->venue);
                                $venueTypeId = $venueModel->VenueArea ? $venueModel->VenueArea->venue_type : null;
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
                                        'venue_type' => $venueTypeId,
                                        'event_category' => $event->event_category,
                                        'event_sub_category' => $event->event_sub_category,
                                        'no_of_attendees' => $event->no_of_attendees,
                                        'vip_present' => $event->vip_present,
                                        'is_recurring' => 0,
                                        'event_type' => ($end->diff($start)->days * 24 * 60 + $end->diff($start)->h * 60 + $end->diff($start)->i) > 240 ? 1 : 2,
                                        'user_id' => $event->user_id,
                                        'venue' => $event->venue,
                                        'approved' => TRUE,
                                        'parent_id' => $event->id,
                                    ]);

                                    $i++;
                                }
                            }
                        }
                    }

                    # Reload the event to reflect the updated 'approved' value
                    $event->refresh();

                    return response()->json($event);
                } catch (\Throwable $e) {

                    return response()->json(["error" => true, "message" => "Internal Server Error: " . $e->getMessage()], 500);
                }

            case 'update':

                $event = Event::find($request->id)->update([
                    'title' => $request->title,
                    'start' => Carbon::parse($request->start),
                    'end' => Carbon::parse($request->end),
                ]);


                return response()->json($event);

            case 'delete':

                $event = Event::find($request->id)->delete();

                return response()->json($event);

            default:
                Log::debug('Invalid request type', ['type' => $request->type]);

                return response()->json(["error" => true, "message" => "Invalid request type"], 400);
        }
    }

    public function fetchFacilitatorItem(Request $request){

        # dd($request->facilitator_id);
        $facilitatorItems = FacilitatorItem::where(['facilitator_id' => $request->facilitator_id, 'active' => 1])->get();
        # dd(json_encode($facilitatorItems));
        return response()->json($facilitatorItems,200);
        # return response()->json(['data' => json_encode($facilitatorItems)],200);
    }

    public function registerFacilitator(Request $request){
        session()->put('registeredFacilitator',$request->checkedValues);
        # dd(session()->get('registeredFacilitator'));
    }
    public function getEvents(Request $request)
    {
        $query = Event::query();

        if ($request->filled('venueArea')) {
            $query->where('venue_area', $request->venueArea);
        }

        if ($request->filled('venue')) {
            $query->where('venue', $request->venue);
        }

        if ($request->filled('date')) {
            $query->whereDate('start', $request->date);
        }

        $events = $query->get();

        return response()->json($events);
    }


    public function render()
    {
        # return view('dashboard');
        # return view('fullcalender');
        $venueAreas = VenueArea::where('active',1)->get();
        $venues = Venue::where('active', 1)
            ->where(function ($query) {
            $query->where('venue_area', '!=', 3)
                  ->orWhere(function ($q) {
                  $q->where('venue_area', 3)
                    ->where('default_display_managed_venues', 1);
                  });
            })
            ->get();
        $facilitators = Facilitator::join('facilitator_items', 'facilitators.id', '=', 'facilitator_items.facilitator_id')
            ->where('facilitators.active', 1)
            ->where('facilitator_items.active', 1)
            ->select('facilitators.*') // Select only facilitator columns to avoid duplicate data
            ->distinct()
            ->get();
        $eventTypes = EventType::where('active', 1)->get();
        $eventCategories = EventCategory::where('active', 1)->get();
        $eventSubCategories = EventSubCategory::where('active', 1)->get();
        $campuses = Campus::where('active', 1)->get();
        $venueTypes = Campus::with('venueTypes')->where('active', 1)->get();

        $eventRequesterDepartments = DB::table('event_requesters_departments')
            ->where(['event_requesters_departments.active' => 1, 'event_requesters_departments.user_id' => auth()->user()->id, 'departments.active' => 1])
            ->join('departments','departments.id','=','event_requesters_departments.department_id')
            ->get(array(
                    'departments.id',
                    'departments.dept_abbr',
                    'departments.dept_name',
                )
            );

        return view('dashboard-calendar',compact(
            'campuses',
            'venues',
            'facilitators',
            'venueAreas',
            'venueTypes',
            'eventTypes',
            'eventCategories',
            'eventSubCategories',
            'eventRequesterDepartments',
        ));
    }

    public function fetchChildren(Request $request)
    {
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        # If selected type is campus
        // if (request()->get('type') == 1) {
        //     $description = Campus::where('id', request()->get('parent'))->value('description');
        //     $venueTypes =  VenueType::where(['campus' => request()->get('parent'), 'active' => 1])->select('id', 'name')->get()->toArray();
        //     $venueAreas =  VenueArea::where(['campus' => request()->get('parent'), 'active' => 1])->select('id', 'name')->get()->toArray();
        //     // dd($venueAreas);
        //     if (empty($venueTypes)) {
        //         return response()->json(['message' => 'There are no venue types for the selected campus', 'status' => 0, 'description' => $description, 'venue_areas' => json_encode($venueAreas)], 200);
        //     } else {
        //         return response()->json(['message' => json_encode($venueTypes), 'status' => 1, 'description' => $description, 'venue_areas' => json_encode($venueAreas)], 200);
        //     }
        // }

        # If selected type is venue area (now the first step in your form)
        // if (request()->get('type') == 2) {
        //     $venue = Venue::where('id', request()->get('parent'))->first();
        //     $description = $venue->description;
        //     $managedLocally = $venue->VenueArea?->managed_locally;
        //     $venueType = $venue->VenueArea->venue_type;

        //     # If the venue area is managed locally, select only the default display for the venues
        //     if ($managedLocally) {
        //         $venues =  Venue::where(['venue_area' => request()->get('parent'), 'active' => 1, 'default_display_managed_venues' => 1])->select('id', 'name', 'capacity', 'requires_approval')->get()->toArray();
        //     } else {
        //         $venues =  Venue::where(['venue_area' => request()->get('parent'), 'active' => 1])->select('id', 'name', 'capacity', 'requires_approval')->get()->toArray();
        //     }

        //     if (empty($venues)) {
        //         return response()->json([
        //             'message' => 'There are no venues for the selected venue area',
        //             'status' => 0,
        //             'description' => $description,
        //             'venue_type' => $venueType
        //         ], 200);
        //     } else {
        //         return response()->json([
        //             'message' => json_encode($venues),
        //             'status' => 1,
        //             'description' => $description,
        //             'venue_type' => $venueType
        //         ], 200);
        //     }
        // }

        # If selected type is an event category
        if (request()->get('type') == 3) {
            $description = EventCategory::where('id', request()->get('parent'))->value('description');
            $eventSubCategories = DB::table('event_category_event_sub_category')
                ->join('event_sub_categories', 'event_category_event_sub_category.event_sub_category_id', '=', 'event_sub_categories.id')
                ->where('event_category_event_sub_category.event_category_id', request()->get('parent'))
                ->where('event_sub_categories.active', 1)
                ->select('event_sub_categories.id', 'event_sub_categories.name')
                ->inRandomOrder()
                ->get()
                ->toArray();

            if (empty($eventSubCategories)) {
                return response()->json([
                    'message' => 'There are no event sub-categories for the selected event category',
                    'status' => 0,
                    'description' => $description
                ], 200);
            } else {
                return response()->json([
                    'message' => json_encode($eventSubCategories),
                    'status' => 1,
                    'description' => $description
                ], 200);
            }
        }
    }

    public function fetchEventsPerSelection(Request $request){

        $events = Event::where(['active' => 1, 'approved' => 1])
            ->where('start', '>=', Carbon::parse($request->startDate)->toDateTimeString())
            ->where('end', '<=', Carbon::parse($request->endDate)->toDateTimeString())
            ->sum('no_of_attendees');

        return response()->json(['no_of_attendees' => $events]);
    }

    public function clearCalendarFilterSearch(){
        session()->forget(['appliedCalendarFilters', 'filteredVenueAreaName', 'filteredVenueName']);
        return redirect('/dashboard');
    }

    public function deleteEventRequest()
    {
//        if(Auth::user()?->id !== $this->event?->user_id ||  !Auth::user()->hasRole('Admin') || ( !Auth::user()->hasRole('HoD') && $departmentId !== $this->event?->event_department)){
////            session()->flash('error', 'You do not have permission to delete this event.');
//            $message = 'Delete Failed! You do not have Appropriate permissions to delete this event request.';
//            $alert_class = 'alert-danger';
//        }else {
//            FileUpload::where('event_id', $this->eventId)->delete();
//            EventGuest::where('event_id', $this->eventId)->delete();
//            Event::find($this->eventId)->delete();
//
////        session()->flash('message', 'Event request deleted successfully.');
//            $message = 'Success! Event request deleted successfully';
//            $alert_class = 'alert-success';
//        }
//        session()->flash('message', $message);
//        session()->flash('alert-class', $alert_class);
//        return redirect()->route('dashboard');
        FileUpload::where('event_id', $this->eventId)->delete();
        EventGuest::where('event_id', $this->eventId)->delete();
        Event::find($this->eventId)->delete();

        $message = 'Success! Event request deleted successfully';
        $alert_class = 'alert-success';
//        session()->flash('message', 'Event request deleted successfully.');
        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        return redirect()->route('dashboard');
    }
}
