<?php

namespace App\Http\Livewire\Department;

use App\Models\Department;
use Carbon\Carbon;
use Livewire\Component;
use Mockery\Exception;

class Edit extends Component
{
    public $department;
    public $dept_name;
    public $dept_abbr;
    public $active;

    public function mount($id)
    {
        if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
            # return redirect('dashboard');
        }

        $this->department = Department::find($id);
        $this->dept_name = $this->department->dept_name;
        $this->dept_abbr = $this->department->dept_abbr;
        $this->active = $this->department->active;
    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'dept_name' => 'required|min:1|max:255',
            'dept_abbr' => 'required|max:255'
        ]);

        if($this->active){
            $validatedData['active'] = 1;
        }else{
            $validatedData['active'] = 0;
        }

        $updateArray = array(
            'dept_name' => $validatedData['dept_name'],
            'dept_abbr' => $validatedData['dept_abbr'],
            'created_by' => auth()->user()->id,
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        );

        $findDepartment = Department::where('dept_abbr',$validatedData['dept_abbr'])->first();
        if(!is_null($findDepartment)){
            unset($updateArray['dept_abbr']);
        }

        $message = 'Failed to Update Department';
        $alert_class = 'alert-danger';
        $departments = Create::getAllDepartments();

        if(Department::where('id' , $this->department->id)->update($updateArray)){
            $message = 'Department Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        return back()->with($departments);
    }

    public function render()
    {
        $departments = Create::getAllDepartments();
        return view('livewire.department.edit',compact('departments'));
    }
}
