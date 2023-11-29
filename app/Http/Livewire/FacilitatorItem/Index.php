<?php

namespace App\Http\Livewire\FacilitatorItem;

use App\Models\FacilitatorItem;
use Livewire\Component;

class Index extends Component
{
    //    public function mount()
//    {
//        if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
//            return redirect('dashboard');
//        }
//    }

    public function render()
    {
        $facilitators_item = $this->getAllFacilitatorItems();
        return view('livewire.facilitator-item.index' ,compact('facilitators_item'));
    }

    public static function getAllFacilitatorItems()
    {
        return FacilitatorItem::leftJoin('users', 'users.id', '=', 'facilitators_item.created_by') ->get(['facilitators_item.*','users.other_names']);
    }
}
