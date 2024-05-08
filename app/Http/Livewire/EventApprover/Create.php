<?php

namespace App\Http\Livewire\EventApprover;

use App\Models\User;
use Livewire\Component;
use App\Models\Approver;
use App\Models\Department;
use App\Models\ApprovalLevel;
use Symfony\Component\Uid\Ulid;

class Create extends Component
{
    public $approval_levels;
    public $approval_level_id;
    public $users;
    public $user_id;
    public $departments;
    public $department_id;
    public $event_type_id;
    public $active;
    public function submit()
    {
        $validatedData = $this->validate([
            'approval_level_id' => 'required',
            'user_id' => 'required',
            'department_id' => 'required',
            'active' => 'required',
        ]);

        $validatedData['ulid'] = Ulid::generate();

        $message = 'Failed to Add Venue Charge';
        $alert_class = 'alert-danger';

        if (Approver::create($validatedData)) {
            $message = 'Venue Charge Successfully Added';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('eventApprover');
    }

    public function render()
    {
        $this->departments = Department::all();
        $this->approval_levels = ApprovalLevel::all();
        $this->users = User::all();
        return view('livewire.event-approver.create', [
            'departments' => $this->departments,
            'approval_levels' => $this->approval_levels,
            'users' => $this->users,
        ]);
    }
    
}
