<?php

namespace App\Http\Livewire\Facilitator;

use App\Models\Facilitator;
use App\Models\User;
use Livewire\Component;

class Create extends Component
{
    public $name;
    public $email;
    public $description;
    public $contact_person;

    public function mount()
    {
        /*if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
            return redirect('dashboard');
        }*/

    }

    public function submit()
    {
        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            // 'email' => 'required|unique:facilitators|max:255',
            'email' => 'max:255',
            'contact_person' => 'required|max:255',
            'description' => 'max:255|nullable'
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
        $users = User::where('active',1)->with('departments')->get();
        /*foreach($users as $user) {
            foreach($user->departments as $departments){
                echo $user->last_name.' : '.$departments->dept_abbr;
            }
        }
        dd($users);*/
        return view('livewire.facilitator.create' ,compact('facilitators','users'));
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
