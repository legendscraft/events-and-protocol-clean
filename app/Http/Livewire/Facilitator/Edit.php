<?php

namespace App\Http\Livewire\Facilitator;

use App\Models\Facilitator;
use Carbon\Carbon;
use Livewire\Component;

class Edit extends Component
{
    public $facilitator;
    public $name;
    public $email;
    public $active;

//    public function mount($id)
//    {
//        if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
//            return redirect('dashboard');
//        }
//
//        $this->department = Department::find($id);
//        $this->dept_name = $this->department->dept_name;
//        $this->dept_abbr = $this->department->dept_abbr;
//        $this->active = $this->department->active;
//    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'email' => 'required|max:255'
        ]);

        if($this->active){
            $validatedData['active'] = 1;
        }else{
            $validatedData['active'] = 0;
        }

        $updateArray = array(
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'created_by' => auth()->user()->id,
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        );

        $findFacilitator = Facilitator::where('email',$validatedData['email'])->first();
        if(!is_null($findFacilitator)){
            unset($updateArray['email']);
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
        return back()->with($facilitators);
    }
    public function render()
    {
        $facilitators = Create::getAllfacilitators();
        return view('livewire.facilitator.edit',compact('facilitators'));
    }
}
