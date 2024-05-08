<?php

namespace App\Http\Livewire\EventApprover;

use Livewire\Component;
use App\Models\Approver;

class Index extends Component
{
    public static function getAllApprovers()
    {
        return Approver::select('approvers.*', 'approval_levels.level as level', 'users.other_names as name','departments.dept_name as dept_name')
            ->join('approval_levels', 'approvers.approval_level_id', '=', 'approval_levels.id')
            ->join('users', 'approvers.user_id', '=', 'users.id')
            ->join('departments', 'approvers.department_id', '=', 'departments.id')
            ->get();
    }
    public function render()
    {
        $getAllApprovers = $this->getAllApprovers();
        return view('livewire.event-approver.index',compact('getAllApprovers'));
    }
}
