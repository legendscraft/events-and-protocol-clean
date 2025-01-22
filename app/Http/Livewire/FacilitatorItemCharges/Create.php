<?php

namespace App\Http\Livewire\FacilitatorItemCharges;

use Livewire\Component;
use App\Models\EventType;
use App\Models\Facilitator;
use App\Models\FacilitatorItem;
use App\Models\FacilitatorItemCharge;

class Create extends Component
{
    public $facilitators;
    public $facilitator_items = [];
    public $facilitator_id;
    public $facilitator_item_id;
    public $event_types;
    public $event_type_id;
    public $charges;
    public $active;

    public function mount()
    {
        $this->facilitators = Facilitator::all();
        $this->event_types = EventType::all();
    }

    public function updatedFacilitatorId($value)
    {
        $this->facilitator_items = FacilitatorItem::where('facilitator_id', $value)->get();
        $this->facilitator_item_id = null; 
    }

    public function render()
    {
        return view('livewire.facilitator-item-charges.create');
    }
    public function submit()
    {
        $validatedData = $this->validate([
            'facilitator_item_id' => 'required',
            'event_type_id' => 'required',
            'charges' => 'required|numeric',
            'active' => 'required',
        ]);

        $message = 'Failed to Add Venue Charge';
        $alert_class = 'alert-danger';

        if (FacilitatorItemCharge::create($validatedData)) {
            $message = 'Facilitator Item Charge Successfully Added';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('facilitator-item-charge');
    }

    // public function render()
    // {
    //     $this->venues = VenueType::where('active',1)->get();
    //     $VenueAreas = Create::getAllVenueAreas();
    //     return view('livewire.venue-area.create', compact('VenueAreas'));
    // }
    // public function render()
    // {
    //     $this->facilitators = Facilitator::all();
    //     $this->facilitator_items = FacilitatorItem::all();
    //     $this->event_types = EventType::all();
    //     // $VenueCharges = Create::getAllVenueCharges();

    //     return view('livewire.facilitator-item-charges.create');
    // }

    // public static function getAllVenueCharges()
    // {
    //     $activeVenueCharges = FacilitatorItemCharge::where('active', '=', 1)->count();
    //     $inactiveVenueCharges = VenueCharge::where('active', '=', 0)->count();
    //     $VenueCharges['Active_VenueAreas'] = $activeVenueCharges;
    //     $VenueCharges['Inactive_VenueAreas'] = $inactiveVenueCharges;

    //     return json_encode($VenueCharges);
    // }
}
