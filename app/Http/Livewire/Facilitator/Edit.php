<?php

namespace App\Http\Livewire\Facilitator;

use App\Models\Facilitator;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Livewire\Component;

class Edit extends Component
{
    public $facilitator;
    public $name;
    public $email;
    public $description;
    public $contact_person;
    public $active;

    public function mount($id)
    {
        /*if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
            return redirect('dashboard');
        }*/

        $this->facilitator = Facilitator::find($id);
        $this->name = $this->facilitator->name;
        $this->email = $this->facilitator->email;
        $this->contact_person = $this->facilitator->contact_person;
        $this->description = $this->facilitator->description;
        $this->active = $this->facilitator->active;
    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'email' => 'max:255',
            'contact_person' => 'required|max:255',
            'description' => 'max:255|nullable'
        ]);

        if($this->active){
            $validatedData['active'] = 1;
        }else{
            $validatedData['active'] = 0;
        }

        $updateArray = array(
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'description' => $validatedData['description'],
            'contact_person' => $validatedData['contact_person'],
            'created_by' => auth()->user()->id,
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
        return back()->with($facilitators);
    }
    public function render(): View|Application|Factory|\Illuminate\Contracts\Foundation\Application
    {
        $facilitators = Create::getAllfacilitators();
        $users = User::where('active',1)->with('departments')->get();
        return view('livewire.facilitator.edit',compact('facilitators','users'));
    }
}
