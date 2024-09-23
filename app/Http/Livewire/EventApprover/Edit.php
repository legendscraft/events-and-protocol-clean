<?php

namespace App\Http\Livewire\EventApprover;

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use App\Models\Approver;
use App\Models\Department;
use App\Models\ApprovalLevel;

class Edit extends Component
{
    public $approver;
    public $approval_levels;
    public $approval_level_id;
    public $users;
    public $user_id;
    public $departments;
    public $department_id;
    public $active;
    public $can_approve_own_requests;


    public function mount($id)
    {
        $this->approver = Approver::find($id);
        $this->approval_level_id = $this->approver->approval_level_id;
        $this->user_id = $this->approver->user_id;
        $this->department_id = $this->approver->department_id;
        $this->active = $this->approver->active;
        $this->can_approve_own_requests = $this->approver->can_approve_own_requests;
    }


    public function update()
    {
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'approval_level_id' => 'required',
            'user_id' => 'required',
            'department_id' => 'required',
            'can_approve_own_requests' => 'required',
            'active' => 'required',
        ]);
        // dd($validatedData);


        $updateArray = [
            'approval_level_id' => $validatedData['approval_level_id'],
            'user_id' => $validatedData['user_id'],
            'department_id' => $validatedData['department_id'],
            'can_approve_own_requests' => $validatedData['can_approve_own_requests'],
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        ];

        // $findVenueCharge= Approver::where('charges', $validatedData['charges'])->first();
        // if (!is_null($findVenueCharge)) {
        //     unset($updateArray['charges']);
        // }

        $message = 'Failed to Update Event Approver';
        $alert_class = 'alert-danger';

        $updatedItem = Approver::where('id', $this->approver->id)->update($updateArray);

        if ($updatedItem) {
            $message = 'Event Approver Updated Successfully';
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
        $approversPerDepartment = Create::getApproversPerDepartment();
        return view('livewire.event-approver.edit', [
            'departments' => $this->departments,
            'approval_levels' => $this->approval_levels,
            'users' => $this->users,
            'approversPerDepartment' => $approversPerDepartment,
        ]);
    }
}
