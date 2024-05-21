<?php

namespace App\Http\Livewire\EventRequesterDepartment;

use App\Models\Department;
use App\Models\EventRequesterDepartment;
use App\Models\User;
use Livewire\Component;
use Symfony\Component\Uid\Ulid;

class Create extends Component
{
    public  $users , $user_id, $departments, $department_id,  $active;

    public function submit()
    {
        $validatedData = $this->validate([

            'user_id' => 'required',
            'department_id' => 'required',
            'active' => 'required',
        ]);

        $validatedData['ulid'] = Ulid::generate();

        $message = 'Failed to Add  Event Requester';
        $alert_class = 'alert-danger';

        if (EventRequesterDepartment::create($validatedData)) {
            $message = ' Department Event RequesterSuccessfully Added';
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
        return view('livewire.event-requester-department.create', [
            'departments' => $this->departments,
            'users' => $this->users,
        ]);
    }
}
