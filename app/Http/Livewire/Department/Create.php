<?php

namespace App\Http\Livewire\Department;

use App\Models\Department;
use Livewire\Component;

class Create extends Component
{

    public $dept_name;
    public $dept_abbr;

    public function mount()
    {
        if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
            # return redirect('dashboard');
        }
    }

    public function submit()
    {
        $validatedData = $this->validate([
            'dept_name' => 'required|min:1|max:255',
            'dept_abbr' => 'required|unique:departments|max:255'
        ]);

        $validatedData['created_by'] = auth()->user()->id;

        $message = 'Failed to Create Department';
        $alert_class = 'alert-danger';

        if(Department::create($validatedData)){
            $message = 'Department Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('department');
    }

    public function render()
    {
        $departments = Create::getAllDepartments();
        return view('livewire.department.create',compact('departments'));
    }

    public static function getAllDepartments()
    {
        $activeDepartments = Department::where( 'active','=',1)->count();
        $inactiveDepartments = Department::where( 'active','=',0)->count();
        $departments['Active_Departments'] = $activeDepartments;
        $departments['Inactive_Departments'] = $inactiveDepartments;

        return json_encode($departments);
    }
}
