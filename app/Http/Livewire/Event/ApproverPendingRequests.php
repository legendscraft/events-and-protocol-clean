<?php

namespace App\Http\Livewire\Event;

use App\Models\Event;
use Livewire\Component;

class ApproverPendingRequests extends Component
{
    public static function getAllUnapprovedEvents($userId)
    {
        return Event::leftJoin('venues', 'venues.id', '=', 'events.venue')
            ->leftJoin('departments', 'departments.id', '=', 'events.event_department')
            ->join('users', 'users.id', '=', 'events.user_id')
            ->join('role_user', 'role_user.user_id', '=', 'users.id')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->select('events.*', 'venues.name as venue_name', 'departments.dept_abbr as department_abbr')
            // Get only unapproved events
            ->where('approved', 0)
            // Exclude the BasicUser role
            ->whereNotIn('roles.name', ['BasicUser'])
            // Filter by the user's ID
            ->where('events.user_id',  $userId)
            ->get();
    }

    public function render()
    {
        $userId = auth()->id();
        $events = ApproverPendingRequests::getAllUnapprovedEvents($userId);
        return view('livewire.event.approver-pending-requests', compact('events'));
    }
}
