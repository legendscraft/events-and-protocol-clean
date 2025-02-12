<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Users extends Component
{
    public function mount() {
        if (!Auth::user()->hasRole('Admin')) {
            return redirect()->to('/dashboard');
        }
    }
    public function render()
    {
        return view('livewire.users');
    }
}
