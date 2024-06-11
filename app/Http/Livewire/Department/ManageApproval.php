<?php

namespace App\Http\Livewire\Department;

use App\Models\User;
use Livewire\Component;
use App\Models\Approver;
use App\Models\Department;
use App\Models\ApprovalLevel;
use Symfony\Component\Uid\Ulid;
use Illuminate\Support\Facades\DB;

class ManageApproval extends Component
{
    public $department;
    public $approval_level_id;
    public $user_id;
    public $active;
    public $can_approve_own_requests;

    public function mount($id)
    {
        $this->department = Department::find($id);
    }

    public function render()
    {
        $approvalLevels = ApprovalLevel::all();

        $assignedApprovers = Approver::where('department_id', $this->department->id)
            ->when($this->approval_level_id, function($query) {
                $query->where('approval_level_id', $this->approval_level_id);
            })
            ->pluck('user_id');
        $availableApprovers = User::whereNotIn('id', $assignedApprovers)->get();

        $departmentApprovers = Approver::leftJoin('departments', 'approvers.department_id', '=', 'departments.id')
            ->leftJoin('users', 'approvers.user_id', '=', 'users.id')
            ->leftJoin('approval_levels', 'approvers.approval_level_id', '=', 'approval_levels.id')
            ->where('departments.id', $this->department->id)
            ->when($this->approval_level_id, function($query) {
                $query->where('approvers.approval_level_id', $this->approval_level_id);
            })
            ->get([
                'approvers.*',
                'departments.dept_name as department_name',
                'users.other_names as name',
                'approval_levels.level as level',
            ]);

        $approvalLevelsData = $this->getApprovalLevelsData();

        return view('livewire.department.manage-approval', [
            'departmentApprovers' => $departmentApprovers,
            'approvalLevelsData' => $approvalLevelsData,
            'approvalLevels' => $approvalLevels,
            'availableApprovers' => $availableApprovers, // Pass all users to the view
        ]);
    }



    public function submit()
    {
        // Validate the form fields
        $this->validate([
            'approval_level_id' => 'required',
            'user_id' => 'required',
            'active' => 'required',
        ]);

        $ulid = Ulid::generate();

        Approver::updateOrCreate(
            [
                'department_id' => $this->department->id,
                'user_id' => $this->user_id,
            ],
            [
                'approval_level_id' => $this->approval_level_id,
                'active' => $this->active,
                'can_approve_own_requests' => $this->can_approve_own_requests ?? 0,
                'ulid' => $ulid
            ]
        );

        $this->reset([
            'approval_level_id',
            'user_id',
            'active',
            'can_approve_own_requests',
        ]);
        $this->emit('refreshComponent');
        session()->flash('success', 'Approver record has been saved successfully.');
    }

    public function changeStatus($approverId)
    {
        $approver = Approver::find($approverId);

        if ($approver) {
            $approver->active = !$approver->active; // Toggle the status
            $approver->save();
        }
        $this->emit('refreshComponent');
    }


    public function getApprovalLevelsData()
    {
        $approvalLevels = Approver::select('approval_levels.level', DB::raw('count(*) as total'))
            ->leftJoin('approval_levels', 'approvers.approval_level_id', '=', 'approval_levels.id')
            ->where('approvers.department_id', $this->department->id)
            ->where('approvers.active', 1)
            ->groupBy('approval_levels.level')
            ->get();

        return $approvalLevels->toArray();
    }
}
