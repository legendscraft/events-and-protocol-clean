<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Livewire\Component;

class Index extends Component
{
    public function render()

    {
        $users = $this->getAllUsers();
        return view('livewire.user.index', compact('users') );
    }


    public static function getAllUsers()
    {
        return User::all();
    }
}
