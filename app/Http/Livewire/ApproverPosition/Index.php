<?php

namespace App\Http\Livewire\ApproverPosition;

use App\Models\ApprovalLevel;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public function deleteApprovalLevel($id)
    {
        $approvalLevel = ApprovalLevel::find($id);

        if ($approvalLevel) {
            $approvalLevel->active = 0;
            $approvalLevel->save();
            $approvalLevel->delete();

            $this->resetPositions();

            session()->flash('auth-message', 'Approval Level Deleted Successfully.');
        } else {
            session()->flash('auth-message', 'Approval Level Not Found.');
        }
    }

    public function restoreApprovalLevel($id)
    {
        $approvalLevel = ApprovalLevel::withTrashed()->find($id);

        if ($approvalLevel) {
            $approvalLevel->active = 1;
            $approvalLevel->restore();
            $approvalLevel->save();

            $this->resetPositions();

            session()->flash('auth-message', 'Approval Level Restored Successfully.');
        } else {
            session()->flash('auth-message', 'Approval Level Not Found.');
        }
    }

    public function resetPositions()
    {
        $approvalLevels = ApprovalLevel::where('active', 1)->orderBy('position', 'asc')->get();

        foreach ($approvalLevels as $index => $level) {
            $level->update(['position' => $index + 1]);
        }
    }

    public function updateApproverPosition($items)
    {
        foreach ($items as $item) {
            $approvalLevel = ApprovalLevel::find($item['value']);
            if ($approvalLevel) {
                $approvalLevel->update(['position' => $item['order']]);
            }
        }
        $this->resetPositions();
        session()->flash('auth-message', 'Approver Position Updated Successfully.');
    }

    public function render()
    {
        $approvalLevels = $this->getApprovePositions();
        return view('livewire.approver-position.index', compact('approvalLevels'));
    }

    public function getApprovePositions()
    {
        if (Auth::user()->hasRole('Admin')) {
            return ApprovalLevel::withTrashed()->orderBy('position', 'asc')->get();
        }

        return ApprovalLevel::where('active', 1)->orderBy('position', 'asc')->get();
    }
}
