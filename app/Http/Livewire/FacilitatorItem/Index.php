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
        # return FacilitatorItem::leftJoin('users', 'users.id', '=', 'facilitators_item.created_by') ->get(['facilitators_item.*','users.other_names']);
        return FacilitatorItem::where('active',1)->with('facilitator', 'user')->get();
    }
}
