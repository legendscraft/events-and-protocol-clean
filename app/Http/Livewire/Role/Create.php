<?php

namespace App\Http\Livewire\Role;

use App\Models\Role;
use Livewire\Component;

class Create extends Component
{
    public $name;
    public $display_name;
    public $description;
    public function submit()
    {
        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'display_name' => 'required|max:255',
            'description' => 'required|max:255'
        ]);

        $validatedData['created_by'] = auth()->user()->id;

        $message = 'Failed to Create Role';
        $alert_class = 'alert-danger';

        if(Role::create($validatedData)){
            $message = 'Role Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('roles');
    }
    public function render()
    {
        return view('livewire.role.create');
    }
}
