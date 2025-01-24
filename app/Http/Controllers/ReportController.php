<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class ReportController extends Controller
{
    public function downloadreport()
    {
        $selectedYear = request()->query('year', now()->year);

        $pdf = app(PDF::class);

//        $departmentEvents = DB::table('events')
//            ->join('users', 'events.created_by', '=', 'users.id')
//            ->join('user_department', 'users.id', '=', 'user_department.user_id')
//            ->join('departments', 'user_department.department_id', '=', 'departments.id')
//            ->select('departments.dept_abbr', 'departments.dept_name', DB::raw('COUNT(events.id) as event_count'))
//            ->whereYear('events.created_at', $selectedYear)
////            ->where('events.hod_approved', 1)
////            ->where('events.event_admin_approved', 1)
//            ->groupBy('departments.dept_abbr')
//            ->orderByDesc('event_count')
//            ->limit(10)
//            ->get();
        $departmentEvents = DB::table('events')
            ->join('users', 'events.user_id', '=', 'users.id')
            ->join('user_department', 'users.id', '=', 'user_department.user_id')
            ->join('departments', 'user_department.department_id', '=', 'departments.id')
            ->select('departments.dept_abbr', 'departments.dept_name', DB::raw('COUNT(events.id) as event_count'))
            ->whereYear('events.created_at', $selectedYear)
            ->groupBy('departments.dept_abbr','departments.dept_name')
            ->orderByDesc('event_count')
            ->limit(10)
            ->get();

        foreach ($departmentEvents as $departmentEvent) {
            $departmentEvent->events = DB::table('events')
                ->join('users', 'events.user_id', '=', 'users.id')
                ->join('user_department', 'users.id', '=', 'user_department.user_id')
                ->join('departments', 'user_department.department_id', '=', 'departments.id')
                ->select('events.title')
                ->where('departments.dept_abbr', $departmentEvent->dept_abbr)
                ->whereYear('events.created_at', $selectedYear)
                ->get();
        }


        // Venue Events Query
        $venueEvents = DB::table('events')
            ->join('venues', 'events.venue', '=', 'venues.id')
            ->select('venues.name as venue_name', DB::raw('COUNT(events.id) as event_count'))
            ->whereYear('events.created_at', $selectedYear)
//            ->where('events.hod_approved', 1)
//            ->where('events.event_admin_approved', 1)
            ->groupBy('venues.name')
            ->orderByDesc('event_count')
            ->limit(10)
            ->get();

        $eventTypes = DB::table('events')
            ->join('venue_types', 'events.venue_type', '=', 'venue_types.id')
            ->join('campuses', 'venue_types.campus', '=', 'campuses.id')
            ->select(
                DB::raw('IF(venue_types.name = "Internal", "Internal", "External") as event_type'),
                'campuses.name as campus_name',
                DB::raw('COUNT(events.id) as event_count')
            )
            ->whereYear('events.created_at', $selectedYear)
            ->groupBy('event_type','campus_name', 'venue_types.name')
            ->get();

        // Approved vs Unapproved Events Query
        $approvedVsUnapprovedEvents = DB::table('events')
            ->select(DB::raw('IF(approved = 1, "Approved", "Unapproved") as approval_status'), DB::raw('COUNT(id) as event_count'))
            ->whereYear('events.created_at', $selectedYear)
            ->groupBy('approval_status')
            ->get();

        $eventGuests = DB::table('events')
            ->leftJoin('event_guests', 'events.id', '=', 'event_guests.event_id')
            ->leftJoin('venues', 'events.venue', '=', 'venues.id')
            ->select('events.id as event_id', 'events.title as event_title','venues.name as venue_name', 'events.start as start', 'events.end as end', DB::raw('COUNT(event_guests.id) as guest_count'))
            ->where('events.approved', 1)
            ->whereYear('events.created_at', $selectedYear)
            ->groupBy('events.id', 'event_title','venue_name','start','end')
            ->orderByDesc('guest_count')
            ->get();

        $mostRequestedItems = DB::table('events')
            ->join('event_items', 'events.id', '=', 'event_items.event_id')
            ->join('facilitator_items', 'event_items.facilitator_item_id', '=', 'facilitator_items.id')
            ->join('facilitators', 'facilitator_items.facilitator_id', '=', 'facilitators.id')
            ->select('facilitator_items.id as facilitator_item_id','facilitators.name as facilitator_name', 'facilitator_items.name as facilitator_item_name', DB::raw('COUNT(event_items.id) as usage_count'))
            ->where('events.approved', 1)
            ->groupBy('facilitator_items.id', 'facilitator_item_name','facilitator_name')
            ->whereYear('events.created_at', $selectedYear)
            ->orderByDesc('usage_count')
            ->limit(10)
            ->get();

        $eventFacilitators = DB::table('events')
            ->join('event_items', 'events.id', '=', 'event_items.event_id')
            ->join('facilitator_items', 'event_items.facilitator_item_id', '=', 'facilitator_items.id')
            ->join('facilitators', 'facilitator_items.facilitator_id', '=', 'facilitators.id')
            ->select('events.id as event_id', 'events.title as event_title',
                     DB::raw('GROUP_CONCAT(DISTINCT facilitators.name SEPARATOR ", ") as names'),
                     DB::raw('COUNT(DISTINCT facilitators.id) as facilitator_count'))
            ->where('events.approved', 1)
            ->whereYear('events.created_at', $selectedYear)
            ->groupBy('events.id', 'event_title')
            ->orderByDesc('facilitator_count')
            ->limit(10)
            ->get();


        $data = [
            'title' => 'Events and protocol report',
            'year' => $selectedYear,
            'departmentEvents' => $departmentEvents,
            'venueEvents' => $venueEvents,
            'eventTypes' => $eventTypes,
            'approvedVsUnapprovedEvents' => $approvedVsUnapprovedEvents,
            'eventGuests' => $eventGuests,
            'mostRequestedItems' => $mostRequestedItems,
            'eventFacilitators' => $eventFacilitators,
            'image_path' => 'img/strathmore_logo.png',
        ];

        $html = View::make('reports.event_reports', $data)->render();


        $pdf->loadHtml($html);

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download();
    }
}
