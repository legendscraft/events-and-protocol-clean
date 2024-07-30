<?php

namespace App\Http\Livewire;

use App\Models\Campus;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventSubCategory;
use App\Models\EventType;
use App\Models\Facilitator;
use App\Models\FacilitatorItem;
use App\Models\Venue;
use App\Models\VenueArea;
use App\Models\VenueType;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Symfony\Component\Uid\Ulid;

class Dashboard extends Component
{
    public $title, $purpose, $venue, $vip_present, $no_of_attendees, $event_facilitator;
    public function mount(Request $request){
        # dd('Hit');
        /*$event = Calendar::event(
            "Valentine's Day", //event title
            true, //full day event?
            '2015-02-14', //start time, must be a DateTime object or valid DateTime format (http://bit.ly/1z7QWbg)
            '2015-02-14', //end time, must be a DateTime object or valid DateTime format (http://bit.ly/1z7QWbg),
            1, //optional event ID
            [
                'url' => 'http://full-calendar.io'
            ]
        );
        dd($event);*/
        if($request->ajax()) {
            $data = Event::where('approved', 1)
                ->join('venues', 'events.venue', '=', 'venues.id')
                ->get(['events.id', 'events.title', 'events.start', 'events.end', 'events.venue', 'venues.venue_area','events.no_of_attendees']);
            return response()->json($data);
        }
    }

    public function ajax(Request $request)
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        switch ($request->type) {
            case 'add':
                /* -----------------Begin Validation Checks----------------- */
                if(empty($request->campus)){ return response()->json(["error" => true, "message" => "Error: Campus is a required field"]); }
                if(empty($request->venue_type)){ return response()->json(["error" => true, "message" => "Error: Venue Type is a required field"]); }
                if(empty($request->venue_area)){ return response()->json(["error" => true, "message" => "Error: Venue Area is a required field"]); }
                if(empty($request->venue)){ return response()->json(["error" => true, "message" => "Error: Venue is a required field"]); }
                if(empty($request->event_category)){ return response()->json(["error" => true, "message" => "Error: Event Category is a required field"]); }
                if(empty($request->event_sub_category)){ return response()->json(["error" => true, "message" => "Error: Event Subcategory is a required field"]); }
                if(empty($request->event_type)){ return response()->json(["error" => true, "message" => "Error: Event Type is a required field"]); }
                if(empty($request->event_owning_department)){ return response()->json(["error" => true, "message" => "Error: Event Owning Department is a required field"]); }
                if(empty($request->title)){ return response()->json(["error" => true, "message" => "Error: Event Name is a required field"]); }
                if(empty($request->end)){ return response()->json(["error" => true, "message" => "Error: Event End Date and Time is a required field"]); }
                if(empty($request->no_of_attendees_value)){ return response()->json(["error" => true, "message" => "Error: Please provide the number of attendees"]); }
                if($request->no_of_attendees_value > $request->selected_venue_capacity_value){ return response()->json(["error" => true, "message" => "Error: The event attendees exceed the selected venue capacity"]); }
                /* -----------------End Validation Checks----------------- */

                $selectedVenue = Venue::findOrFail($request->venue);
                if ($selectedVenue->min_booking_hours > 0) {
                    // Calculate the minimum allowed booking start time
                    $minBookingStartTime = Carbon::now()->addHours($selectedVenue->min_booking_hours);

                    // Convert start time from request to Carbon instance
                    $eventStartTime = Carbon::parse($request->start);

                    // Calculate the maximum allowed booking start time
                    $maxBookingStartTime = $eventStartTime->subHours($selectedVenue->min_booking_hours);

                    // Check if the current time is within the acceptable booking window
                    if (Carbon::now()->gt($maxBookingStartTime)) {
                        return response()->json([
                            "error" => true,
                            "message" => "Error:  You cannot create an event with this venue less than {$selectedVenue->min_booking_hours} hours before the event start time. Pick another venue or adjust your timing"
                        ]);
                    }
                }

                /*$vip_present = 0;
                if($request->vip_present){
                    $vip_present = 1;
                }*/

                /*$has_registration_fees = 0;
                if($request->has_registration_fees){
                    $has_registration_fees = 1;
                }*/

                /*$event = NewEvent::create([
                    'title' => $request->title,
                    'start' => $request->start,
                    'end' => $request->end,
                ]);*/
                $start = new DateTime($request->start);
                $end = new DateTime($request->end);
                $today = date('Y-m-d H:i:sA');

                if($today > $start){
                    return response()->json(["error" => true, "message" => "Error: Start date must be in the future"]);
                }

                // Calculate the difference between $end and $start
                $interval = $end->diff($start);

                if ($start > $end) {
                    return response()->json(["error" => true, "message" => "Error: Start date is greater than End date"]);
                }

                if ($start == $end) {
                    return response()->json(["error" => true, "message" => "Error: Start and End dates are equal"]);
                }

                // Get the difference in total minutes
                $diffInMinutes = ($interval->days * 24 * 60) + ($interval->h * 60) + $interval->i;

                if($request->event_type == 1 && $diffInMinutes < 240){
                    return response()->json(["error" => true, "message" => "Error: You selected 'Full Day' but your event duration is LESS THAN 4 hours"]);
                }

                if($request->event_type == 2 && $diffInMinutes >= 240){
                    return response()->json(["error" => true, "message" => "Error: You selected 'Half Day' but your event duration is MORE THAN 4 hours"]);
                }

                $event = Event::create([
                    // 'uuid' => (string) \Illuminate\Support\Str::uuid(),
                    'ulid' => Ulid::generate(),
                    'title' => $request->title,
                    'start' => Carbon::parse($request->start),
                    'end' => Carbon::parse($request->end),
                    'purpose' => $request->purpose,
                    'event_department' => $request->event_owning_department,
                    'venue_type' => $request->venue_type,
                    'event_category' => $request->event_category,
                    'event_sub_category' => $request->event_sub_category,
                    'no_of_attendees' => $request->no_of_attendees_value,
                    'vip_present' => (int) $request->vip_present,
                    'event_type' => $request->event_type,
                    'user_id' => auth()->user()->id,
                    'venue' => $request->venue,
//                    'has_registration_fees' => (int) $request->has_registration_fees,
                ]);

                $registeredFacilitators = array();
                if(session()->has('registeredFacilitator')){
                    $registeredFacilitators = session()->get('registeredFacilitator');
                }

                if(!empty($registeredFacilitators)){
                    foreach ($registeredFacilitators as $registeredFacilitator){
                        DB::table('event_facilitators')->insert([
                            [
                                'event_id' => $event->id,
                                'facilitator_id' => $registeredFacilitator,
                                'created_by' => auth()->user()->id,
                                'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                                'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))
                            ],
                        ]);
                    }
                    session()->forget('registeredFacilitator');
                }

                return response()->json($event);
                break;
            case 'update':
                /*$event = NewEvent::find($request->id)->update([
                    'title' => $request->title,
                    'start' => $request->start,
                    'end' => $request->end,
                ]);*/

                $event = Event::find($request->id)->update([
                    'title' => $request->title,
                    'start' => Carbon::parse($request->start),
                    'end' => Carbon::parse($request->end),
                ]);

                return response()->json($event);
                break;
            case 'delete':
                # $event = NewEvent::find($request->id)->delete();
                $event = Event::find($request->id)->delete();
                return response()->json($event);
                break;
            default:
                # code...
                break;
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
        $venues = Venue::where('active', 1)->get(['id', 'name', 'venue_area']);
        $facilitators = Facilitator::all();
        $eventTypes = EventType::where('active', 1)->get();
        $eventCategories = EventCategory::where('active', 1)->get();
        $eventSubCategories = EventSubCategory::where('active', 1)->get();
        $campuses = Campus::where('active', 1)->get();
        $venueTypes = Campus::with('venueTypes')->where('active', 1)->get();

        /*foreach($venueTypes as $venueType){
            foreach($venueType->venueTypes as $venueT){
                var_dump($venueType->name.': '.$venueT->name);
            }
        }
        dd($venueTypes);*/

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
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        # If selected type is campus
        if(request()->get('type') == 1){
            $description = Campus::where('id', request()->get('parent'))->value('description');
            $venueTypes =  VenueType::where(['campus' => request()->get('parent'), 'active' => 1])->select('id', 'name')->get()->toArray();
            $venueAreas =  VenueArea::where(['campus' => request()->get('parent'), 'active' => 1])->select('id', 'name')->get()->toArray();
            // dd($venueAreas);
            if(empty($venueTypes)){
                return response()->json(['message' => 'There are no venue types for the selected campus', 'status' => 0, 'description' => $description, 'venue_areas' => json_encode($venueAreas)],200);
            }else{
                return response()->json(['message' => json_encode($venueTypes), 'status' => 1, 'description' => $description, 'venue_areas' => json_encode($venueAreas)],200);
            }
        }

        # If selected type is venue area
        if(request()->get('type') == 2){
            $managedLocally = VenueArea::where('id', request()->get('parent'))->value('managed_locally');
            $description = VenueArea::where('id', request()->get('parent'))->value('description');

            # If the venue area is managed locally, select only the default display for the venues
            if($managedLocally){
                $venues =  Venue::where(['venue_area' => request()->get('parent'), 'active' => 1, 'default_display_managed_venues' => 1])->select('id', 'name', 'capacity', 'requires_approval')->get()->toArray();
            }else{
                $venues =  Venue::where(['venue_area' => request()->get('parent'), 'active' => 1])->select('id', 'name', 'capacity', 'requires_approval')->get()->toArray();
            }

            if(empty($venues)){
                return response()->json(['message' => 'There are no venues for the selected venue area', 'status' => 0, 'description' => $description, 'venue_areas' => ''],200);
            }else{
                return response()->json(['message' => json_encode($venues), 'status' => 1, 'description' => $description, 'venue_areas' => ''],200);
            }
        }

        # If selected type is an event category
        if(request()->get('type') == 3){
            $description = EventCategory::where('id', request()->get('parent'))->value('description');
              // Join the pivot table with the subcategories table
            $eventSubCategories = DB::table('event_category_event_sub_category')
                ->join('event_sub_categories', 'event_category_event_sub_category.event_sub_category_id', '=', 'event_sub_categories.id')
                ->where('event_category_event_sub_category.event_category_id', request()->get('parent'))
                ->where('event_sub_categories.active', 1)
                ->select('event_sub_categories.id', 'event_sub_categories.name')
                ->inRandomOrder() // Randomize the order of the results
                ->get()
                ->toArray();
            if(empty($eventSubCategories)){
                return response()->json(['message' => 'There are no event sub-categories for the selected event category', 'status' => 0, 'description' => $description, 'venue_areas' => ''],200);
            }else{
                return response()->json(['message' => json_encode($eventSubCategories), 'status' => 1, 'description' => $description, 'venue_areas' => ''],200);
            }
        }

    }
}
