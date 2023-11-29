<?php

namespace App\Http\Livewire\Facilitator;

use App\Models\Facilitator;
use Livewire\Component;

class Create extends Component
{
    public $name;
    public $email;
    public $description;

//    public function mount()
//    {
//        if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
//            return redirect('dashboard');
//        }
//    }

    public function submit()
    {
        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'email' => 'required|unique:facilitators|max:255',
            'description' => 'nullable'
        ]);

        $validatedData['created_by'] = auth()->user()->id;

        $message = 'Failed to Create facilitator';
        $alert_class = 'alert-danger';

        if(Facilitator::create($validatedData)){
            $message = 'Facilitator Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('facilitator');
    }

    public function render()
    {
        $facilitators = Create::getAllFacilitators();
        return view('livewire.facilitator.create' ,compact('facilitators'));
    }

    public static function getAllFacilitators()
    {
        $activeFacilitators = Facilitator::where( 'active','=',1)->count();
        $inactiveFacilitators = Facilitator::where( 'active','=',0)->count();
        $facilitators['Active_Facilitators'] = $activeFacilitators;
        $facilitators['Inactive_Facilitators'] = $inactiveFacilitators;

        return json_encode($facilitators);
        }
}
