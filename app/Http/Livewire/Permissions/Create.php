<?php

namespace App\Http\Livewire\Permissions;

use App\Models\Permission;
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
        
        $validatedData['uuid'] = (string) \Illuminate\Support\Str::uuid();
        
        $message = 'Failed to Create Permissions';
        $alert_class = 'alert-danger';

        if(Permission::create($validatedData)){
            $message = 'Permission Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('permissions');
    }
    public function render()
    {
        return view('livewire.permissions.create');
    }
}
