<?php

namespace App\Http\Livewire\Facilitator;

use App\Models\Department;
use App\Models\User;
use Livewire\Component;
use App\Models\Facilitator;
use App\Models\Approver;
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
    public $approver_id;  // New field for selecting an approver
    public $approvers;    // Holds the list of approvers

    public function mount()
    {
        /*if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
            return redirect('dashboard');
        }*/
        $this->departments = Department::all();
        $this->approvers = Approver::where('active', 1)->get();  // Fetch only active approvers
    }

    public function submit()
    {
        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'department_id' => 'required',
            'description' => 'max:255|nullable',
            'requires_notification' => 'nullable',
            'min_booking_hours' => 'required|integer|min:0|max:72',
            'email' => 'nullable',
            'active' => 'required',
            'approver_id' => 'required|exists:approvers,id',  // Validation for approver_id
        ]);

        $validatedData['ulid'] = Ulid::generate();

        // Create the facilitator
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

    public function updatedDepartmentId($value)
    {
        $department = Department::find($value);
        if ($department) {
            $this->name = $department->dept_abbr . ' ';
        } else {
            $this->name = '';
        }
    }

    public function render()
    {
        $facilitators = Create::getAllFacilitators();
        $this->departments = Department::all()->where('active', '=' , 1 );
        return view('livewire.facilitator.create',compact('facilitators'));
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
