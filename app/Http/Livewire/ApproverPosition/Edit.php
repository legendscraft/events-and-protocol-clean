<?php

namespace App\Http\Livewire\ApproverPosition;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\ApprovalLevel;

class Edit extends Component
{
    public $approvalLevel;
    public $level;
    public $slug;
    // public $position;
    public $can_upload_files;
    public $is_facilitator_approver;
    public $is_requester_confirmation;
    public $selectedPosition;
    public $active;

    public function mount($id)
    {
        $this->approvalLevel = ApprovalLevel::find($id);
        $this->level = $this->approvalLevel->level;
        $this->slug = $this->approvalLevel->slug;
        // $this->position = $this->approvalLevel->position;
        // $this->selectedPosition = $this->approvalLevel->level;
        $this->can_upload_files = $this->approvalLevel->can_upload_files;
        $this->is_facilitator_approver = $this->approvalLevel->is_facilitator_approver;
        $this->is_requester_confirmation = $this->approvalLevel->is_requester_confirmation;
        $this->active = $this->approvalLevel->active;
    }

    public function update()
    {
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'level' => 'required|min:1|max:255',
            'slug' => 'required|max:255',
            'can_upload_files' => 'required',
            'is_facilitator_approver' => 'required',
            'is_requester_confirmation' => 'required',
            'active' => 'required',
        ]);

        $updateArray = [
            'level' => $validatedData['level'],
            'slug' => $validatedData['slug'],
            'can_upload_files' => $validatedData['can_upload_files'],
            'is_facilitator_approver' => $validatedData['is_facilitator_approver'],
            'is_requester_confirmation' => $validatedData['is_requester_confirmation'],
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        ];

        $message = 'Failed to Update Approver Position';
        $alert_class = 'alert-danger';
        if (ApprovalLevel::where('id', $this->approvalLevel->id)->update($updateArray)) {
            $message = 'Approver Position Updated Successfully';
            $alert_class = 'alert-success';
        }
        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        return redirect('approverPosition');
    }

    public function render()
    {
        $approvalLevels = ApprovalLevel::orderBy('position', 'asc')->get();
        return view('livewire.approver-position.edit', compact('approvalLevels'));
    }
}
