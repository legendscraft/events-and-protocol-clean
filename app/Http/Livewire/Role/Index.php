<?php

namespace App\Http\Livewire\Role;

use App\Models\Role;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $roles = Index::getAllRoles();
        return view('livewire.role.index', compact('roles'));
    }

    public static function getAllRoles(){
        // return Role::with('permissions') ->get(['roles.*']);
        return Role::leftJoin('users', 'users.id', '=', 'roles.created_by')
            ->get(['roles.*', 'users.other_names']);
    }
}
