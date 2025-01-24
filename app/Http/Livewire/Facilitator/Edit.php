<?php

namespace App\Http\Livewire\Facilitator;

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use App\Models\Department;
use App\Models\Facilitator;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;

class Edit extends Component
{
    public $facilitator;
    public $name;
    public $department_id;
    public $description;
    public $active;
    public $email;
    public $requires_notification;
    public $min_booking_hours;
    public $departments;


    public function mount($id)
    {
        /*if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
            return redirect('dashboard');
        }*/

        $this->facilitator = Facilitator::find($id);
        $this->name = $this->facilitator->name;
        $this->description = $this->facilitator->description;
        $this->active = $this->facilitator->active;
        $this->department_id = $this->facilitator->department_id;
        $this->email = $this->facilitator->email;
        $this->requires_notification = $this->facilitator->requires_notification;
        $this->min_booking_hours = $this->facilitator->min_booking_hours;
        $this->departments = Department::all();
    }
    public function updatedDepartmentId($value)
    {
        $department = Department::find($value);
        if ($department) {
            $this->name = $department->dept_abbr . ' ' . $this->facilitator->name;
        } else {
            $this->name = $this->facilitator->name;
        }
    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'max:255|nullable',
            'department_id' => 'required',
            'requires_notification' => 'nullable',
            'email' => 'nullable',
            'min_booking_hours' => 'required|integer|min:0|max:72',
        ]);

        if($this->active){
            $validatedData['active'] = 1;
        }else{
            $validatedData['active'] = 0;
        }

        $updateArray = array(
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'department_id' => $validatedData['department_id'],
            'requires_notification' => $validatedData['requires_notification'],
            'email' => $validatedData['email'],
            'min_booking_hours' => $validatedData['min_booking_hours'],
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        );

        $findFacilitator = Facilitator::where('name',$validatedData['name'])->first();
        if(!is_null($findFacilitator)){
            unset($updateArray['name']);
        }

        $message = 'Failed to Update Facilitator';
        $alert_class = 'alert-danger';
        $facilitators = Create::getAllFacilitators();

        if(Facilitator::where('id' , $this->facilitator->id)->update($updateArray)){
            $message = 'Facilitator Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        return redirect('facilitator');
    }
    public function render(): View|Application|Factory|\Illuminate\Contracts\Foundation\Application
    {
        $facilitators = Create::getAllfacilitators();
        $departments = Department::all()->where('active', '=' , 1 );
        return view('livewire.facilitator.edit',compact('facilitators','departments'));
    }
}
