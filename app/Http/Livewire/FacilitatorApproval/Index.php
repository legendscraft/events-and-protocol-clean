<?php

namespace App\Http\Livewire\FacilitatorApproval;

use Livewire\Component;
use App\Models\Facilitator;
use App\Models\FacilitatorApproval;

class Index extends Component
{
    public function render()
    {
        $facilitatorApprovers = Index::getAllFacilitatorApprover();
        return view('livewire.facilitator-approval.index',compact('facilitatorApprovers'));
    }
    public static function getAllFacilitatorApprover()
    {
        $facilitatorApprovers = Facilitator::where('active', '=', 1)->get();
    
        foreach ($facilitatorApprovers as $facilitator) {
            $approval = FacilitatorApproval::where('facilitator_id', $facilitator->id)->first();
            if ($approval) {
                $facilitator->approved = ($approval->active == 1) ? true : false;
                $facilitator->approved_by = ($approval->active == 1) ? $approval->approver_id : null;
            } else {
                $facilitator->approved = false;
                $facilitator->approved_by = null;
            }
        }
    
        return $facilitatorApprovers;
    }
    
    public function facilitatorApproval($id, $approved = false) {
        $facilitator = Facilitator::find($id);

        if ($facilitator != null) {
            $facilitator->facilitatorApprovals()->syncWithPivotValues([auth()->id()], ['active' => $approved]);
        }
    }
}
