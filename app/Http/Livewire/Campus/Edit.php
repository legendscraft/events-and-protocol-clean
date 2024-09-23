<?php

namespace App\Http\Livewire\Campus;

use Carbon\Carbon;
use App\Models\Campus;
use Livewire\Component;
use Symfony\Component\Uid\Ulid;

class Edit extends Component
{
    public $campus;
    public $name;
    public $description;
    public $charges;
    public $active;

    public function mount($id)
    {
        $this->campus = Campus::find($id);
        $this->name = $this->campus->name;
        $this->description = $this->campus->description;
        $this->active = $this->campus->active;
    }

    public function update()
    {
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'active' => 'required',
        ]);
        $updateArray = [
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        ];

        $message = 'Failed to Update Campus';
        $alert_class = 'alert-danger';
        if (Campus::where('id', $this->campus->id)->update($updateArray)) {
            $message = 'Campus Updated Successfully';
            $alert_class = 'alert-success';
        }
        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        return redirect('campus');
    }

    public function render()
    {
        $Campus = Create::getAllCampuses();
        $campuses = Campus::all()->where('active', '=' , 0 );
        return view('livewire.campus.edit',compact('Campus','campuses'));
    }
}
