<?php

namespace App\Http\Livewire\Role;

use App\Models\Role;
use App\Models\Permission;
use Carbon\Carbon;
use Livewire\Component;

class Edit extends Component
{
    public $role;
    public $name;
    public $description;
    public $display_name;
    public $selectedPermissions = []; // Add this property

    public function mount($id)
    {
        $this->role = Role::find($id);
        $this->name = $this->role->name;
        $this->display_name = $this->role->display_name;
        $this->description = $this->role->description;
        $this->selectedPermissions = $this->role->permissions->pluck('id')->toArray(); // Populate selected permissions
    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'display_name' => 'required|max:15',
        ]);

        // No need to toggle the location property as it's handled directly in the Blade view

        $updateArray = [
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'display_name' => $validatedData['display_name'],
            'created_by' => auth()->user()->id,
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        ];

        $message = 'Failed to Update Role';
        $alert_class = 'alert-danger';

        if (Role::where('id', $this->role->id)->update($updateArray)) {
            // Update selected permissions for the role
            $this->role->permissions()->sync($this->selectedPermissions);

            $message = 'Role Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        return redirect('roles');
    }

    public function render()
    {
        // Fetch all permissions to populate the multi-select dropdown
        $permissions = Permission::all();

        return view('livewire.role.edit', ['permissions' => $permissions]);
    }
}
