<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    public function mount(){
        if (!Auth::user()->hasRole('Admin')) {
            return redirect()->to('/dashboard');
        }
    }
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
