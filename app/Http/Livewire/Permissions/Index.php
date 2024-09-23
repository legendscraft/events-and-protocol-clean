<?php

namespace App\Http\Livewire\Permissions;

use App\Models\Permission;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $permissions = $this->getAllPermissions();
        return view('livewire.permissions.index',compact('permissions'));
    }
    public static function getAllPermissions()
    {
        return Permission::all();
    }
}
