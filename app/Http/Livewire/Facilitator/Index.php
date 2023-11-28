<?php

namespace App\Http\Livewire\Facilitator;

use App\Http\Livewire\Facilitator;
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
        $facilitators = Create::getAllfacilitators();
        return view('livewire.facilitator.index' ,compact('facilitators'));
    }

    public static function getAllfacilitators()
    {
        return \App\Models\Facilitator::leftJoin('users', 'users.id', '=', 'facilitators.created_by') ->get(['facilitators.*','users.other_names']);
    }
}
