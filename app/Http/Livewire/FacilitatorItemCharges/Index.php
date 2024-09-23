<?php

namespace App\Http\Livewire\FacilitatorItemCharges;

use App\Models\FacilitatorItemCharge;
use Livewire\Component;

class Index extends Component
{
    public static function getAllFacilitatorItemCharge()
    {
        return FacilitatorItemCharge::select('facilitator_item_charges.*', 'event_types.name as event_type_name', 'facilitator_items.name as facilitator_item_name')
            ->join('event_types', 'facilitator_item_charges.event_type_id', '=', 'event_types.id')
            ->join('facilitator_items', 'facilitator_item_charges.facilitator_item_id', '=', 'facilitator_items.id')
            ->get();
    }
    public function render()
    {
        $facilitatorItemCharges = $this->getAllFacilitatorItemCharge();
        return view('livewire.facilitator-item-charges.index',compact('facilitatorItemCharges'));
    }
}
