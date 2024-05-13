<?php

namespace App\Http\Livewire\FacilitatorItem;

use App\Models\FacilitatorItem;
use Livewire\Component;

class Index extends Component
{
    public function mount()
    {
        /*if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
            return redirect('dashboard');
        }*/
    }

    public function render()
    {
        $facilitatorItems = $this->getAllFacilitatorItems();
        # dd($facilitatorItems);
        return view('livewire.facilitator-item.index' ,compact('facilitatorItems'));
    }

    public static function getAllFacilitatorItems()
    {
        return FacilitatorItem::leftJoin('facilitators', 'facilitators.id', '=', 'facilitator_items.facilitator_id') 
                                // ->join('facilitator_item_charges','facilitator_item_charges.facilitator_item_id','=','facilitator_items.id')
                                ->get(['facilitator_items.*','facilitators.name as facilitator_name']);
        // return FacilitatorItem::with('facilitator', 'user')->get();
    }
}
