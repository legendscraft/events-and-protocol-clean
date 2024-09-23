<?php

namespace App\Http\Livewire\EventRequesterDepartment;

use App\Models\Department;
use App\Models\EventRequesterDepartment;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;

class Edit extends Component
{
    public  $event_requester_department, $users ,  $user_id,  $departments,  $department_id,  $active;

    public function mount($id)
    {
        $this->event_requester_department = EventRequesterDepartment::find($id);
        $this->user_id = $this->event_requester_department->user_id;
        $this->department_id = $this->event_requester_department->department_id;
        $this->active = $this->event_requester_department->active;
    }

    public function update()
    {
        $validatedData = $this->validate([
            'user_id' => 'required',
            'department_id' => 'required',
            'active' => 'required',
        ]);

        $updateArray = [
            'user_id' => $validatedData['user_id'],
            'department_id' => $validatedData['department_id'],
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))

        ];

        $message = 'Failed to Update Event Requester Department';
        $alert_class = 'alert-danger';

        if ($this->event_requester_department->update($updateArray)) {
            $message = 'Event Requester Department Successfully Updated';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('event-requester-department');
    }
    public function render()
    {
        $this->departments = Department::all();
        $this->users = User::all();
        return view('livewire.event-requester-department.edit', [
            'departments' => $this->departments,
            'users' => $this->users,
        ]);
    }
}
