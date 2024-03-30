<?php

namespace App\Http\Livewire\VenueType;

use Livewire\Component;
use App\Models\VenueType;

class Index extends Component
{
    public function render()
    {
        $venuetypes = $this->getAllVenueTypes();
        return view('livewire.venue-type.index',compact('venuetypes'));
    }
    public static function getAllVenueTypes()
    {
        return VenueType::leftJoin('campuses', 'campuses.id', '=', 'venue_types.campus')
            ->get(['venue_types.*', 'campuses.name as Cname']);
    }
}
