<?php

namespace App\Http\Livewire\Role;

use App\Models\Role;
use App\Models\Permission;
use Livewire\Component;

class Create extends Component
{
    public $name;
    public $display_name;
    public $description;
    public $selectedPermissions = [];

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

        $role = Role::create($validatedData);

        if($role) {
            // Attach selected permissions to the role
            // dd($role->permissions()->sync($this->selectedPermissions));
            $role->permissions()->sync($this->selectedPermissions);

            $message = 'Role Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('roles');
    }

    public function render()
    {
        // Fetch permissions to populate the multi-select dropdown
        $permissions = Permission::all();
        
        return view('livewire.role.create', ['permissions' => $permissions]);
    }
}
