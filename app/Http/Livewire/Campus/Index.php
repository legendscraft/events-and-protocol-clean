<?php

namespace App\Http\Livewire\Campus;

use App\Models\Campus;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $campuses = $this->getAllCampuses();
        return view('livewire.campus.index',compact('campuses'));
    }
    public static function getAllCampuses()
    {
        return Campus::all();
    }
}
