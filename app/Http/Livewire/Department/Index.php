<?php

namespace App\Http\Livewire\Department;

use App\Http\Livewire\Department;
use Livewire\Component;

class Index extends Component
{
    public function mount()
    {
        if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
            # return redirect('dashboard');
        }
    }

    public function render()
    {
        $departments = $this->getAllDepartments();
        return view('livewire.department.index',compact('departments'));
    }

    public static function getAllDepartments()
    {
        return \App\Models\Department::leftJoin('users', 'users.id', '=', 'departments.created_by') ->get(['departments.*','users.other_names']);
    }
}
