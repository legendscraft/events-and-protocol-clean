<?php

namespace App\Http\Livewire\FacilitatorItemCharges;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\EventType;
use App\Models\FacilitatorItem;
use App\Models\FacilitatorItemCharge;

class Edit extends Component
{
    public $facilitator_item_charges;
    public $facilitator_items;
    public $event_types;
    public $facilitator_item_id;
    public $facilitator_item_ids;
    public $venue_ids;
    public $event_type;
    public $event_type_id;
    public $charges;
    public $active;


    public function mount($id)
    {
        $this->facilitator_item_charges = FacilitatorItemCharge::find($id);
        $this->facilitator_item_id = $this->facilitator_item_charges->facilitator_item_id;
        $this->event_type_id = $this->facilitator_item_charges->event_type_id;
        $this->charges = (float) $this->facilitator_item_charges->charges;
        $this->active = $this->facilitator_item_charges->active;
        // $this->charge_per_capacity = $this->venue_charges->charge_per_capacity;
        // $this->active = $this->venue_charges->active;
        // $this->facilitator_items = FacilitatorItem::all();
        // $this->facilitator_item_id = $this->facilitator_item_charges->id;
        // $this->event_type = EventType::where('active',1)->get();

    }

    public function update()
    {
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'facilitator_item_id' => 'required',
            'event_type_id' => 'required',
            'charges' => 'required|numeric',
        ]);

        if($this->active){
            $validatedData['active'] = 1;
        }else{
            $validatedData['active'] = 0;
        }

        $updateArray = [
            'facilitator_item_id' => $validatedData['facilitator_item_id'],
            'event_type_id' => $validatedData['event_type_id'],
            'charges' => $validatedData['charges'],
            'active' => $validatedData['active'],
            'updated_at' => Carbon::now()
        ];

        $message = 'Failed to Update Facilitator Item Charge';
        $alert_class = 'alert-danger';

        $updatedItem = FacilitatorItemCharge::where('id', $this->facilitator_item_charges->id)->update($updateArray);

        if ($updatedItem) {
            $message = 'Facilitator Item Charge Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('facilitator-item-charge');
    }


    public function render()
    {
        $this->facilitator_items = FacilitatorItem::all();
        $this->event_types = EventType::all();
        // $VenueCharges = Create::getAllVenueCharges();
        return view('livewire.facilitator-item-charges.edit');
    }
}
