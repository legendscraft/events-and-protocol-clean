<?php

namespace App\Http\Livewire\Event;

use App\Models\ApprovalLevel;
use App\Models\Event;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class ApproverPendingRequests extends Component
{
    public static function getAllUnapprovedEvents($userId)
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

        //  Admin can view ALL pending events
        if ($isAdmin) {
            return Event::query()
                ->leftJoin('venues', 'venues.id', '=', 'events.venue')
                ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
                ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
                ->where('events.approved', 0)
                ->get();
        }

        //  If user is an EventsAdmin, show only events pending `admin-approval`
        if ($isEventsAdmin) {
            $adminApprovalLevel = ApprovalLevel::query()->where('slug', 'admin-approval')->first();

            return Event::query()
                ->leftJoin('venues', 'venues.id', '=', 'events.venue')
                ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
                ->whereDoesntHave('approvalWorkflows', function (Builder $query) use ($adminApprovalLevel) {
                    $query->where('approval_level_id', $adminApprovalLevel->id);
                })
                ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
                ->get();
        }

        //  If user has the Finance role, show only events pending `finance-approval` across all departments
        if ($isFinance) {
            $financeApprovalLevel = ApprovalLevel::query()->where('slug', 'finance-approval')->first();

            return Event::query()
                ->leftJoin('venues', 'venues.id', '=', 'events.venue')
                ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
                ->whereDoesntHave('approvalWorkflows', function (Builder $query) use ($financeApprovalLevel) {
                    $query->where('approval_level_id', $financeApprovalLevel->id);
                })
                ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
                ->get();
        }

        // If user is a facilitator, return pending events for `facilitator-approval`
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
                ->whereDoesntHave('approvalWorkflows', function (Builder $query) use ($facilitatorApprovalLevel) {
                    $query->where('approval_level_id', $facilitatorApprovalLevel->id);
                })
                ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
                ->get();
        }

        // If user is a HoD, show events pending department approval
        if ($isHoD) {
            // Access the departments through the pivot table
            $departments = $user->departments;
            // If there is more than one department, we will fetch pending events for each department
            return Event::query()
                ->leftJoin('venues', 'venues.id', '=', 'events.venue')
                ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
                ->whereIn('events.event_department', $departments->pluck('id')) // Match events belonging to any of the user's departments
                ->whereDoesntHave('approvalWorkflows', function (Builder $query) {
                    $query->where('approval_level_id', ApprovalLevel::where('slug', 'department-approval')->first()->id);
                })
                ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
                ->get();
        }

        // If user is not Admin, EventsAdmin, Finance, Facilitator, or HoD, return empty collection
        return collect();
    }

    public function render()
    {
        $userId = auth()->id();
        $events = ApproverPendingRequests::getAllUnapprovedEvents($userId);
        return view('livewire.event.approver-pending-requests', compact('events'));
    }
}
