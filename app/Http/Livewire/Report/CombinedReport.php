<?php

namespace App\Http\Livewire\Report;


use Carbon\Carbon;
use App\Models\User;
use App\Models\Event;
use App\Models\Guest;
use App\Models\Venue;
use Livewire\Component;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\EventsReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Session;

class CombinedReport extends Component
{
    public $currentYear;
    public $eventCount;
    public $totalGuests;
    public $activeUsers;

    public $selectedYear;
    public $departmentEvents;
    public $venueEvents;
    public $pendingApproval;
    public $approvedEvents;
    public $eventGuests;
    public $mostRequestedItems;
    public $eventFacilitators;
    public $approvedVsUnapprovedEvents;
    public $startDate;
    public $endDate;
    public $venues;
    public $selectedVenue;

    public $eventTypes;


    public function mount()
    {
        $this->venues = Venue::where('active', 1)->get();
        $this->currentYear = Carbon::now()->year;
        $this->selectedYear = $this->currentYear;
        $this->loadData();
    }
    public function download(Request $request)
    {
        $validated = $request->validate([
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
            'selectedVenue' => 'nullable|exists:venues,id'
        ]);


        $startDate = Carbon::parse($validated['startDate'])->startOfDay();
        $endDate = Carbon::parse($validated['endDate'])->endOfDay();

        $query = Event::query()
            ->with(['venues', 'user'])
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start', [$startDate, $endDate])
                    ->orWhereBetween('end', [$startDate, $endDate])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('start', '<', $startDate)
                            ->where('end', '>', $endDate);
                    });
            })
            ->when($validated['selectedVenue'], function ($query) use ($validated) {
                return $query->where('venue', $validated['selectedVenue']);
            })
            ->orderBy('start', 'asc');

        $events = $query->get();

        if ($events->isEmpty()) {
            $message = $validated['selectedVenue']
                ? 'No events found for the selected venue during this period.'
                : 'No events found for the selected period.';

            return back()
                ->withInput()
                ->with('error', $message);
        }

        $fileName = 'events_report_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new EventsReportExport($events), $fileName);
    }

    public function onYearChanged()
    {
        $this->emit('filterUpdated', ['selectedYear' => $this->selectedYear]);
        Session::put('yearChanged', $this->selectedYear);
    }

    public function loadData()

    {
        $this->eventCount = Event::whereYear('created_at', $this->selectedYear)->count();
        $this->totalGuests = Guest::whereYear('created_at', $this->selectedYear)->count();
        $this->activeUsers = User::where('active', 1)->count();
        $this->pendingApproval = Event::where('approved', 0)->whereYear('created_at', $this->selectedYear)->count();
        $this->approvedEvents = Event::where('approved', 1)->whereYear('created_at', $this->selectedYear)->count();


        $this->departmentEvents = DB::table('events')
            ->join('users', 'events.user_id', '=', 'users.id')
            ->join('user_department', 'users.id', '=', 'user_department.user_id')
            ->join('departments', 'user_department.department_id', '=', 'departments.id')
            ->select('departments.dept_abbr', DB::raw('COUNT(events.id) as event_count'))
            ->whereYear('events.created_at', $this->selectedYear)
//            ->where('events.hod_approved', 1)
//            ->where('events.event_admin_approved', 1)
            ->groupBy('departments.dept_abbr')
            ->orderByDesc('event_count')
            ->limit(10)
            ->get();

        // Venue Events Query
        $this->venueEvents = DB::table('events')
            ->join('venues', 'events.venue', '=', 'venues.id')
            ->select('venues.name as venue_name', DB::raw('COUNT(events.id) as event_count'))
            ->whereYear('events.created_at', $this->selectedYear)
//            ->where('events.hod_approved', 1)
//            ->where('events.event_admin_approved', 1)
            ->groupBy('venues.name')
            ->orderByDesc('event_count')
            ->limit(10)
            ->get();
        // dd($this->venueEvents);

            $this->eventTypes = DB::table(DB::raw("(
                    SELECT
                        IF(venue_types.name = 'Internal', 'Internal', 'External') as event_type,
                        campuses.name as campus_name,
                        events.id
                    FROM events
                    JOIN venues ON events.venue = venues.id
                    JOIN venue_areas ON venues.venue_area = venue_areas.id
                    JOIN campuses ON venue_areas.campus = campuses.id
                    JOIN venue_types ON venue_areas.venue_type = venue_types.id
                    WHERE YEAR(events.created_at) = {$this->selectedYear}
                ) as derived"))
                ->select(
                    'event_type',
                    'campus_name',
                    DB::raw('COUNT(id) as event_count')
                )
                ->groupBy('event_type', 'campus_name')
                ->get();

            // $this->eventTypes = DB::table('events')
            //     ->join('venues','events.venue', '=', 'venues.id')
            //     ->join('venue_areas','venues.venue_area', '=', 'venue_areas.id')
            //     ->join('campuses','venue_areas.campus', '=', 'campuses.id')
            //     ->join('venue_types','venue_areas.venue_type', '=', 'venue_types.id')
            //     ->select(DB::raw('IF(venue_types.name = "Internal", "Internal","External") as event_type'),
            //         'campuses.name as campus_name',
            //         DB::raw('COUNT(events.id) as event_count'))
            //     ->whereYear('events.created_at', $this->selectedYear)
            //     ->groupBy('event_type', 'campus_name')
            //     ->get();


        // Approved vs Unapproved Events Query
        $this->approvedVsUnapprovedEvents = DB::table('events')
            ->select(DB::raw('IF(approved = 1, "Approved", "Unapproved") as approval_status'), DB::raw('COUNT(id) as event_count'))
            ->whereYear('created_at', $this->selectedYear)
            ->groupBy('approval_status')
            ->get();

        $this->eventGuests = DB::table('events')
            ->select('events.id as event_id', 'events.title as event_title', DB::raw('COUNT(event_guests.id) as guest_count'))
            ->leftJoin('event_guests', 'events.id', '=', 'event_guests.event_id')
            ->whereYear('events.created_at', $this->selectedYear)
            ->groupBy('events.id', 'event_title')
            ->where('events.approved', 1)
            ->orderByDesc('guest_count')
            ->limit(10)
            ->get();

        $this->mostRequestedItems = DB::table('events')
            ->join('event_items', 'events.id', '=', 'event_items.event_id')
            ->join('facilitator_items', 'event_items.facilitator_item_id', '=', 'facilitator_items.id')
            ->join('facilitators', 'facilitator_items.facilitator_id', '=', 'facilitators.id')
            ->select('facilitator_items.id as facilitator_item_id', 'facilitator_items.name as facilitator_item_name', DB::raw('COUNT(event_items.id) as usage_count'))
            ->where('events.approved', 1)
            ->groupBy('facilitator_items.id', 'facilitator_item_name')
            ->whereYear('events.created_at', $this->selectedYear)
            ->orderByDesc('usage_count')
            ->limit(10)
            ->get();

        $this->eventFacilitators = DB::table('events')
            ->join('event_items', 'events.id', '=', 'event_items.event_id')
            ->join('facilitator_items', 'event_items.facilitator_item_id', '=', 'facilitator_items.id')
            ->join('facilitators', 'facilitator_items.facilitator_id', '=', 'facilitators.id')
            ->select('events.id as event_id', 'events.title as event_title', DB::raw('COUNT(DISTINCT facilitators.id) as facilitator_count'))
            ->where('events.approved', 1)
            ->groupBy('events.id', 'events.title')
            ->whereYear('events.created_at', $this->selectedYear)
            ->orderByDesc('facilitator_count')
            ->limit(10)
            ->get();

            // $this->eventFacilitators = DB::table('events')
            // ->join('event_items', 'events.id', '=', 'event_items.event_id')
            // ->join('facilitator_items', 'event_items.facilitator_item_id', '=', 'facilitator_items.id')
            // ->join('facilitators', 'facilitator_items.facilitator_id', '=', 'facilitators.id')
            // ->select('events.id as event_id', 'events.title as event_title', DB::raw('COUNT(DISTINCT facilitators.id) as facilitator_count'))
            // // ->where('events.approved', 1) // Uncomment this if you need to filter approved events only
            // ->whereYear('events.created_at', $this->selectedYear)
            // ->groupBy('events.id', 'events.title')
            // ->orderByDesc('facilitator_count')
            // ->limit(10)
            // ->get();

        // dd($this->eventFacilitators);

        $this->emit('chartDataUpdated', [
            'eventCounts' => $this->departmentEvents->pluck('event_count')->toArray(),
            'departmentAbbrs' => $this->departmentEvents->pluck('dept_abbr')->toArray(),
            'venueEventCounts' => $this->venueEvents->pluck('event_count')->toArray(),
            'venueNames' => $this->venueEvents->pluck('venue_name')->toArray(),
            'eventTypes' => $this->eventTypes->pluck('event_count')->toArray(),
            'eventTypeLabels' => $this->eventTypes->pluck('event_type')->toArray(),
            'eventApprovalsLabels' => $this->approvedVsUnapprovedEvents->pluck('approval_status'),
            'eventGuestCounts' => $this->eventGuests->pluck('guest_count')->map(function($count) {
                return $count ?? 0;
            })->toArray(),
            'eventGuestsLabels' => $this->eventGuests->pluck('event_title')->toArray(),
            'mostRequestedItemsCount' => $this->mostRequestedItems->pluck('usage_count')->map(function($count) {
                return $count ?? 0;
            })->toArray(),
            'mostRequestedItemsLabels' => $this->mostRequestedItems->pluck('facilitator_item_name')->toArray(),
            'eventFacilitatorsCount' => $this->eventFacilitators->pluck('facilitator_count')->map(function($count) {
                return $count ?? 0;
            })->toArray(),
            'eventFacilitatorsLabels' => $this->eventFacilitators->pluck('event_title')->toArray(),
            'approvedVsUnapprovedEventsCount' => $this->approvedVsUnapprovedEvents->pluck('event_count'),
            'selectedYear' => $this->selectedYear,

        ]);
        $this->emit('$refresh');
    }

    public function render()
    {
        return view('livewire.report.combined-report', [
            'departmentEvents' => $this->departmentEvents,
            'venueEvents' => $this->venueEvents,
            'eventTypes' => $this->eventTypes,
            'approvedVsUnapprovedEvents' => $this->approvedVsUnapprovedEvents,
            'eventGuests' => $this->eventGuests,
            'mostRequestedItems' => $this->mostRequestedItems,
        ])
            ->with('noData', $this->departmentEvents->isEmpty());
    }

    public function updatedSelectedYear()
    {
        $this->loadData();
    }


}
