<?php

namespace App\Http\Livewire\Role;

use App\Models\Role;
use Livewire\Component;

class Show extends Component
{
    public function mount($id)
    {
        if (!auth()->user()->hasRole('Admin')) {
            return redirect('dashboard');
        }
        $this->role = Role::find($id);
        $this->name = $this->role->name;
    }

    public function render()
    {
        $role = $this->getRoleDetails($this->role->id);
        return view('livewire.role.show',compact('role'));
    }

    public static function getRoleDetails($id){
        return \App\Models\Role::with('permissions')->where('id',$id)->get(['roles.*']);
    }
}
