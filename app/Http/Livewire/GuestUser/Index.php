<?php

namespace App\Http\Livewire\GuestUser;

use App\Models\Event;
use Illuminate\Http\Request;
use Livewire\Component;

class Index extends Component
{
    public function mount(Request $request){
        if($request->ajax()) {
            $data = Event::get(['id', 'title', 'start', 'end']);
            # var_dump($data);
            return response()->json($data);
        }
    }

    public function render()
    {
        return view('livewire.guest-user.index');
    }
}
