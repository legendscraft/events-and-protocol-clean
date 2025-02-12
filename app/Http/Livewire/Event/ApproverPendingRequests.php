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

        // Check if the user is an EventsFacilitator
        $isFacilitator = $user->roles()->where('name', 'EventsFacilitator')->exists();

        // If Admin, get only events awaiting Admin Approval
        if ($isAdmin) {
            $adminApprovalLevel = ApprovalLevel::query()->where('slug', 'admin-approval')->first();
            return Event::leftJoin('venues', 'venues.id', '=', 'events.venue')
                ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
                ->whereHas('approvers', function (Builder $query) use ($adminApprovalLevel, $userId) {
                    $query->where('approval_level_id', $adminApprovalLevel->id)
                        ->where('user_id', $userId)
                        ->where('active', 1);
                })
                ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
                ->where('events.approved', 0) // Only events that are not yet approved
                ->get();
        }

        // If user is an EventsAdmin
        if ($isEventsAdmin) {
            return Event::query()
                ->leftJoin('venues', 'venues.id', '=', 'events.venue')
                ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
                ->whereHas('approvers', function (Builder $query) use ($userId) {
                    $query->whereHas('approvalLevel', function (Builder $query) {
                        $query->where('slug', 'admin-approval');
                    })
                        ->where('user_id', $userId)
                        ->where('active', 1);
                })
                ->whereDoesntHave('approvalWorkflows', function (Builder $query) {
                    $approvalLevel = ApprovalLevel::query()->where('slug', 'admin-approval')->first();
                    $query->where('approval_level_id', $approvalLevel->id);
                })
                ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
                ->get();
        }

        // If user is a facilitator, return unapproved events for facilitator approval
        if ($isFacilitator) {
            return Event::query()
                ->leftJoin('venues', 'venues.id', '=', 'events.venue')
                ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
                ->whereHas('eventFacilitators', function (Builder $query) {
                    $query->whereHas('facilitatorApprovals', fn(Builder $query) =>
                    $query->where('id', auth()->id())
                    );
                })
                ->whereDoesntHave('approvalWorkflows', function (Builder $query) {
                    $approvalLevel = ApprovalLevel::query()->where('slug', 'facilitator-approval')->first();
                    $query->where('approval_level_id', $approvalLevel->id);
                })
                ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
                ->get();
        }

        // If user is not a facilitator, EventsAdmin, or Admin, return an empty collection
        return collect();
    }

    public function render()
    {
        $userId = auth()->id();
        $events = ApproverPendingRequests::getAllUnapprovedEvents($userId);
        return view('livewire.event.approver-pending-requests', compact('events'));
    }
}
