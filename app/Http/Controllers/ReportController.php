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
            ->join('users', 'events.created_by', '=', 'users.id')
            ->join('user_department', 'users.id', '=', 'user_department.user_id')
            ->join('departments', 'user_department.department_id', '=', 'departments.id')
            ->select('departments.dept_abbr', 'departments.dept_name', DB::raw('COUNT(events.id) as event_count'))
            ->whereYear('events.created_at', $selectedYear)
            ->groupBy('departments.dept_abbr')
            ->orderByDesc('event_count')
            ->limit(10)
            ->get();

        foreach ($departmentEvents as $departmentEvent) {
            $departmentEvent->events = DB::table('events')
                ->join('users', 'events.created_by', '=', 'users.id')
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
            ->select(DB::raw('IF(external_venue_details IS NULL, "Internal", "External") as event_type'), DB::raw('COUNT(id) as event_count'))
            ->whereYear('events.created_at', $selectedYear)
            ->groupBy('event_type')
            ->get();

        // Approved vs Unapproved Events Query
        $approvedVsUnapprovedEvents = DB::table('events')
            ->select(DB::raw('IF(hod_approved = 1 AND event_admin_approved = 1, "Approved", "Unapproved") as approval_status'), DB::raw('COUNT(id) as event_count'))
            ->whereYear('events.created_at', $selectedYear)
            ->groupBy('approval_status')
            ->get();

        $data = [
            'title' => 'Events and protocol report',
            'year' => $selectedYear,
            'departmentEvents' => $departmentEvents,
            'venueEvents' => $venueEvents,
            'eventTypes' => $eventTypes,
            'approvedVsUnapprovedEvents' => $approvedVsUnapprovedEvents,
            'image_path' => 'img/strathmore_logo.png',
        ];

        $html = View::make('reports.event_reports', $data)->render();


        $pdf->loadHtml($html);

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download();
    }
}
