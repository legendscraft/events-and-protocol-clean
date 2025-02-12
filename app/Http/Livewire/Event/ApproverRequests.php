<?php

namespace App\Http\Livewire\Event;

use App\Models\ApprovalLevel;
use App\Models\Event;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class ApproverRequests extends Component
{
    public static function getAllApprovedEvents($userId)
    {
        $user = auth()->user();

        // Check if the user has the Admin role
        $isAdmin = $user->roles()->where('name', 'Admin')->exists();

        // Check if the user has the EventsAdmin role
        $isEventsAdmin = $user->roles()->where('name', 'EventsAdmin')->exists();

        // Check if the user has the Finance role
        $isFinance = $user->roles()->where('name', 'Finance')->exists();

        // Check if the user is an EventsFacilitator
        $isFacilitator = $user->roles()->where('name', 'EventsFacilitator')->exists();

        // Check if the user is HoD (Head of Department)
        $isHoD = $user->roles()->where('name', 'HoD')->exists();

        // Admin can view ALL approved events, no matter from where
        if ($isAdmin) {
            return Event::query()
                ->leftJoin('venues', 'venues.id', '=', 'events.venue')
                ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
                ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
                ->where('events.approved', 1)
                ->get();
        }

        // If user is an EventsAdmin, show only events approved under `admin-approval`
        if ($isEventsAdmin) {
            $adminApprovalLevel = ApprovalLevel::query()->where('slug', 'admin-approval')->first();

            return Event::query()
                ->leftJoin('venues', 'venues.id', '=', 'events.venue')
                ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
                ->whereHas('approvalWorkflows', function (Builder $query) use ($adminApprovalLevel) {
                    $query->where('approval_level_id', $adminApprovalLevel->id)
                        ->where('approved', 1);
                })
                ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
                ->get();
        }

        // If user has the Finance role, show only events approved at `finance-approval` across all departments
        if ($isFinance) {
            $financeApprovalLevel = ApprovalLevel::query()->where('slug', 'finance-approval')->first();

            return Event::query()
                ->leftJoin('venues', 'venues.id', '=', 'events.venue')
                ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
                ->whereHas('approvalWorkflows', function (Builder $query) use ($financeApprovalLevel) {
                    $query->where('approval_level_id', $financeApprovalLevel->id)
                        ->where('approved', 1);
                })
                ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
                ->get();
        }

        // If user is an EventsFacilitator, return only their approved events
        if ($isFacilitator) {
            $facilitatorApprovalLevel = ApprovalLevel::query()->where('slug', 'facilitator-approval')->first();

            return Event::query()
                ->leftJoin('venues', 'venues.id', '=', 'events.venue')
                ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
                ->whereHas('eventFacilitators', function (Builder $query) {
                    $query->whereHas('facilitatorApprovals', fn(Builder $query) =>
                    $query->where('id', auth()->id())
                    );
                })
                ->whereHas('approvalWorkflows', function (Builder $query) use ($facilitatorApprovalLevel) {
                    $query->where('approval_level_id', $facilitatorApprovalLevel->id)
                        ->where('approved', 1);
                })
                ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
                ->get();
        }

        //  If user is a HoD, show events approved at department-approval stage
        if ($isHoD) {
            // Access the departments through the pivot table
            $departments = $user->departments;
            // Fetch approved events for the user's departments at the "department-approval" stage
            $departmentApprovalLevel = ApprovalLevel::query()->where('slug', 'department-approval')->first();

            return Event::query()
                ->leftJoin('venues', 'venues.id', '=', 'events.venue')
                ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
                ->whereIn('events.event_department', $departments->pluck('id')) // Match events belonging to any of the user's departments
                ->whereHas('approvalWorkflows', function (Builder $query) use ($departmentApprovalLevel) {
                    $query->where('approval_level_id', $departmentApprovalLevel->id)
                        ->where('approved', 1);
                })
                ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
                ->get();
        }

        // If user is not Admin, EventsAdmin, Finance, Facilitator, or HoD, return an empty collection
        return collect();
    }

    public function render()
    {
        $userId = auth()->id();
        $events = ApproverRequests::getAllApprovedEvents($userId);
        return view('livewire.event.approver-requests', compact('events'));
    }
}
