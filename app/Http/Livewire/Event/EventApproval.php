<?php

namespace App\Http\Livewire\Event;

use App\Models\ApprovalLevelStatus;
use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EventApproval extends Component
{
    public $eventId, $eventUlid, $approvalLevelStatuses;
    public function mount($ulid)
    {
        $this->eventUlid = $ulid;
        $this->eventId = Event::where(['ulid' => $ulid, 'active' => 1])->value('id');
        if (is_null($this->eventId)) {
            return redirect()->to('/dashboard');
        }

        $this->eventDetails = Event::where('events.ulid', $ulid)
            ->join('departments', 'departments.id', '=', 'events.event_department')
            ->join('venue_types', 'venue_types.id', '=', 'events.venue_type')
            ->join('campuses', 'campuses.id', '=', 'venue_types.campus')
            ->join('event_sub_categories', 'event_sub_categories.id', '=', 'events.event_sub_category')
            ->join('event_categories', 'event_categories.id', '=', 'event_sub_categories.event_category_id')
            ->join('event_types', 'event_types.id', '=', 'events.event_type')
            ->join('venues', 'venues.id', '=', 'events.venue')
            ->join('users', 'users.id', '=', 'events.user_id')
            ->select(array(
                'events.title',
                'events.start',
                'events.end',
                'events.purpose',
                'events.no_of_attendees',
                'events.vip_present',
                'events.active',
                'departments.dept_abbr',
                'departments.dept_name',
                'venue_types.name as venue_type_name',
                'campuses.name as campus_name',
                'event_sub_categories.name as event_sub_category_name',
                'event_categories.name as event_category_name',
                'event_types.name as event_type_name',
                'venues.name as venue_name',
                DB::raw("CONCAT(users.other_names,' ',users.last_name) AS created_by"),
            ))->get();

        $this->approvalLevelStatuses = ApprovalLevelStatus::where('active', 1)->get();
    }

    public function render()
    {
        return view('livewire.event.event-approval');
    }
}
