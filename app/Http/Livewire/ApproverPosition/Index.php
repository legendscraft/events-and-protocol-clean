<?php

namespace App\Http\Livewire\ApproverPosition;

use App\Models\ApprovalLevel;
use Livewire\Component;

class Index extends Component
{
    public function updateApproverPosition($items){
        // dd($items);
        foreach($items as $item){
            ApprovalLevel::find($item['value'])->update(['position' => $item['order']]);
        }
        session()->flash('auth-message', 'Approver Position Updated Successfully.');
    }
    public function render()
    {
        $approvalLevels = $this->getApprovePositions();
        // dd($approvalLevels);
        return view('livewire.approver-position.index',compact('approvalLevels'));
    }
    public function getApprovePositions(){
        return ApprovalLevel::orderBy('position','asc')->get();
    }

}
