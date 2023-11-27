<?php

namespace App\Http\Livewire\Role;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $roles = Index::getAllRoles();
        return view('livewire.role.index', compact('roles'));
    }

    public static function getAllRoles(){
        return \App\Models\Role::with('permissions') ->get(['roles.*']);
    }
}
