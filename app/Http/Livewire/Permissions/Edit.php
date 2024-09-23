<?php

namespace App\Http\Livewire\Permissions;

use App\Models\Permission;
use Carbon\Carbon;
use Livewire\Component;

class Edit extends Component
{
    public $permission;
    public $name;
    public $description;
    public $display_name;

    public function mount($id)
    {
        $this->permission = Permission::find($id);
        $this->name = $this->permission->name;
        $this->display_name = $this->permission->display_name;
        $this->description = $this->permission->description;
    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'display_name' => 'required|max:100',
        ]);

        // No need to toggle the location property as it's handled directly in the Blade view

        $updateArray = [
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'display_name' => $validatedData['display_name'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        ];

        $message = 'Failed to Update Permission';
        $alert_class = 'alert-danger';

        if (Permission::where('id', $this->permission->id)->update($updateArray)) {
            $message = 'Permission Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        return redirect('permissions');
    }

    public function render()
    {
        return view('livewire.permissions.edit');
    }
}
