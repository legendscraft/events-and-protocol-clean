<?php

namespace App\Http\Livewire\Report;


use App\Models\Department;
use App\Models\Event;
use App\Models\Guest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class CombinedReport extends Component
{
    public $currentYear;
    public $eventCount;
    public $totalGuests;
    public $activeUsers;

    public $selectedYear;
    public $departmentEvents;
    public $venueEvents;

    public $eventTypes;


    public function mount()
    {
        $this->currentYear = Carbon::now()->year;
        $this->selectedYear = $this->currentYear;
        $this->loadData();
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


        $this->departmentEvents = DB::table('events')
            ->join('users', 'events.created_by', '=', 'users.id')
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

        $this->eventTypes = DB::table('events')
            ->select(DB::raw('IF(external_venue_details IS NULL, "Internal", "External") as event_type'), DB::raw('COUNT(id) as event_count'))
            ->whereYear('created_at', $this->selectedYear)
            ->groupBy('event_type')
            ->get();

        // Approved vs Unapproved Events Query
        $this->approvedVsUnapprovedEvents = DB::table('events')
            ->select(DB::raw('IF(hod_approved = 1 AND event_admin_approved = 1, "Approved", "Unapproved") as approval_status'), DB::raw('COUNT(id) as event_count'))
            ->whereYear('created_at', $this->selectedYear)
            ->groupBy('approval_status')
            ->get();



        $this->emit('chartDataUpdated', [
            'eventCounts' => $this->departmentEvents->pluck('event_count')->toArray(),
            'departmentAbbrs' => $this->departmentEvents->pluck('dept_abbr')->toArray(),
            'venueEventCounts' => $this->venueEvents->pluck('event_count')->toArray(),
            'venueNames' => $this->venueEvents->pluck('venue_name')->toArray(),
            'eventTypes' => $this->eventTypes->pluck('event_count')->toArray(),
            'eventTypeLabels' => $this->eventTypes->pluck('event_type')->toArray(),
            'eventApprovalsLabels' => $this->approvedVsUnapprovedEvents->pluck('approval_status'),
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
        ])
            ->with('noData', $this->departmentEvents->isEmpty());
    }

    public function updatedSelectedYear()
    {
        $this->loadData();
    }


}
