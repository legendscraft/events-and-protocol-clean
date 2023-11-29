<?php

namespace App\Http\Livewire\FacilitatorItem;

use App\Models\Facilitator;
use App\Models\FacilitatorItem;
use Livewire\Component;

class Create extends Component
{
    public $name;
    public $units;
    public $description;

//    public function mount()
//    {
//        if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
//            return redirect('dashboard');
//        }
//    }

    public function submit()
    {
        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'units' => 'required|integer',
            'description' => 'nullable'
        ]);

        $validatedData['created_by'] = auth()->user()->id;

        $message = 'Failed to Create facilitator item';
        $alert_class = 'alert-danger';

        if(FacilitatorItem::create($validatedData)){
            $message = 'Facilitator Item Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('facilitatoritem');
    }

    public static function getAllFacilitatorItems()
    {
        $activeFacilitatorsItem = FacilitatorItem::where('active', 1)->count();
        $inactiveFacilitatorsItem = FacilitatorItem::where( 'active','=',0)->count();
        $facilitators_item['Active_Facilitator_items'] = $activeFacilitatorsItem;
        $facilitators_item['Inactive_Facilitator_items'] = $inactiveFacilitatorsItem;

        return json_encode($facilitators_item);
    }

    public function render()
    {

        $facilitators_item = Create::getAllFacilitatorItems();
        return view('livewire.facilitator-item.create',compact('facilitators_item'));
    }
}
