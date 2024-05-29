<?php

namespace App\Http\Livewire\GuestUser;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class Index extends Component
{
    public function mount(Request $request){
        if($request->ajax()) {
            $data = Event::where('approved',1)->get(['id', 'title', 'start', 'end']);
            // Log::info($data->toArray());
            return response()->json($data);
        }
    }

    public function render()
    {
        return view('livewire.guest-user.index');
    }
}
