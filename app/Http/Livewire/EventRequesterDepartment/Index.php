<?php

namespace App\Http\Livewire\EventRequesterDepartment;

use App\Models\EventRequesterDepartment;
use Livewire\Component;

class Index extends Component
{
    public static function getAllEventRequesterDepartments()
    {
        return EventRequesterDepartment::query()->select('event_requesters_departments.*', 'users.other_names as name', 'departments.dept_name as dept_name')
            ->join('users', 'event_requesters_departments.user_id', '=', 'users.id')
            ->join('departments', 'event_requesters_departments.department_id', '=', 'departments.id')
            ->get();
    }

    public function render()
    {
        $getAllEventRequesterDepartments = $this->getAllEventRequesterDepartments();
        return view('livewire.event-requester-department.index', compact('getAllEventRequesterDepartments'));
    }
}
