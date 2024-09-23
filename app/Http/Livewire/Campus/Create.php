<?php

namespace App\Http\Livewire\Campus;

use App\Models\Campus;
use Livewire\Component;
use Symfony\Component\Uid\Ulid;

class Create extends Component
{
    public $name;
    public $description;
    public $active;
    public function submit()
    {
        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'active' => 'required',
        ]);

        $validatedData['ulid'] = Ulid::generate();

        $message = 'Failed to Create Campus';
        $alert_class = 'alert-danger';

        if(Campus::create($validatedData)){
            $message = 'Campus Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('campus');
    }
    public function render()
    {
        $Campus = Create::getAllCampuses();
        $campuses = Campus::all()->where('active', '=' , 1 );
        return view('livewire.campus.create',compact('Campus','campuses'));
    }

    public static function getAllCampuses()
    {
        $activeCampus = Campus::where('active', '=', 1)->count();
        $inactiveCampus = Campus::where('active', '=', 0)->count();
        $Campus['Active_Campuses'] = $activeCampus;
        $Campus['Inactive_Campuses'] = $inactiveCampus;
    
        return json_encode($Campus);
    }
    
}
