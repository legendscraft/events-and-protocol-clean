<?php

namespace App\Http\Livewire\ApproverPosition;

use Livewire\Component;
use App\Models\ApprovalLevel;
use Symfony\Component\Uid\Ulid;

class Create extends Component
{
    public $level;
    public $slug;
    public $can_upload_files;
    public $is_facilitator_approver;
    public $is_requester_confirmation;
    public $active;
    public $selectedPosition;

    public function submit()
    {
        $validatedData = $this->validate([
            'level' => 'required|min:1|max:255',
            'slug' => 'required|max:255',
            'can_upload_files' => 'required',
            'is_facilitator_approver' => 'required',
            'is_requester_confirmation' => 'required',
            'active' => 'required',
        ]);

        if ($this->selectedPosition) {
            $existingLevel = ApprovalLevel::where('level', $this->selectedPosition)->first();

            if ($existingLevel) {
                $positionToInsert = $existingLevel->position + 1;
                ApprovalLevel::where('position', '>=', $positionToInsert)
                ->increment('position');

                $validatedData['position'] = $positionToInsert;

            } else {
                $validatedData['position'] = 1;
            }
        } else {
            $validatedData['position'] = 1;
        }

        $validatedData['ulid'] = Ulid::generate();

        $message = 'Failed to add Approver Level';
        $alert_class = 'alert-danger';

        if (ApprovalLevel::create($validatedData)) {
            $message = 'Approval Level Added Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('approverPosition');
    }

    public function render()
    {
        $approvalLevels = ApprovalLevel::orderBy('position', 'asc')->get();
        return view('livewire.approver-position.create', compact('approvalLevels'));
    }
}
