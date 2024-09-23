<?php

namespace App\Http\Livewire\Facilitator;

use Livewire\Component;
use App\Models\Facilitator;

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
        $facilitators = $this->getAllFacilitators();
        return view('livewire.facilitator.index' ,compact('facilitators'));
    }

    public static function getAllfacilitators()
    {
        return Facilitator::leftJoin('departments', 'facilitators.department_id','departments.id')
                ->get(['facilitators.*','departments.dept_name as dept_name']);
    }
}
