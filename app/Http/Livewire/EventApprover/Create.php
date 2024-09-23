<?php

namespace App\Http\Livewire\EventApprover;

use App\Models\User;
use Livewire\Component;
use App\Models\Approver;
use App\Models\Department;
use App\Models\ApprovalLevel;
use Symfony\Component\Uid\Ulid;
use Illuminate\Support\Facades\DB;

class Create extends Component
{
    public $approval_levels;
    public $approval_level_id;
    public $users;
    public $user_id;
    public $departments;
    public $department_id;
    public $event_type_id;
    public $can_approve_own_requests;
    public $active;
    public function submit()
    {
        $validatedData = $this->validate([
            'approval_level_id' => 'required',
            'user_id' => 'required',
            'department_id' => 'required',
            'can_approve_own_requests' => 'required',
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
        $approversPerDepartment = self::getApproversPerDepartment();
        $this->departments = Department::all();
        $this->approval_levels = ApprovalLevel::all();
        $this->users = User::all();

        return view('livewire.event-approver.create', [
            'departments' => $this->departments,
            'approval_levels' => $this->approval_levels,
            'users' => $this->users,
            'approversPerDepartment' => $approversPerDepartment,
        ]);
    }

    public static function getApproversPerDepartment()
    {
        $approvers = DB::table('approvers')
                       ->join('departments', 'approvers.department_id', '=', 'departments.id')
                       ->select('departments.dept_name as department_name', DB::raw('count(approvers.id) as total'))
                       ->groupBy('departments.dept_name')
                       ->get();

        return json_encode($approvers);
    }


}
