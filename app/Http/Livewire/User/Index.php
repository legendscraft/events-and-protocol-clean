<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        # User::with('departments')->get();
        return view('livewire.user.index');
    }
}
