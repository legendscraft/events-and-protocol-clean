<?php

namespace App\Http\Livewire\Facilitator;

use App\Models\Department;
use App\Models\User;
use Livewire\Component;
use App\Models\Facilitator;
use Symfony\Component\Uid\Ulid;

class Create extends Component
{
    public $name;
    public $description;
    public $active;
    public $department_id;
    public $departments;
    public $requires_notification;
    public $min_booking_hours;
    public $email;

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
            'department_id' => 'required',
            'description' => 'max:255|nullable',
            'requires_notification' => 'required',
            'min_booking_hours' => 'required',
            'email' => 'required',
            'active' => 'required',
        ]);

        $validatedData['ulid'] = Ulid::generate();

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
        $this->departments = Department::all()->where('active', '=' , 1 );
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
