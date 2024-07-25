<?php

namespace App\Http\Livewire\FacilitatorItem;

use Livewire\Component;
use App\Models\Facilitator;
use App\Models\FacilitatorItem;
use Symfony\Component\Uid\Ulid;

class Create extends Component
{

    public $name;
    public $charges;
    public $description;
    public $facilitators;
    public $facilitator_id;
    public $is_sharable;
    public $active;
//    public $outsourced;


    public function mount()
    {
        /*if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
            return redirect('dashboard');
        }*/
    }

    public function submit()
    {
        $validatedData = $this->validate([
            'facilitator_id' => 'required',
            'name' => 'required|min:1|max:255',
            // 'charges' => 'max:255',
            'description' => 'nullable',
            'is_sharable' => 'required',
            'active' => 'required',
//            'outsourced' => 'required',
        ]);

        $validatedData['ulid'] = Ulid::generate();

        # $facilitatorItem = FacilitatorItem::create($validatedData);
        // Attach the selected facilitator to the facilitator item
        # $facilitatorItem->facilitators()->attach($validatedData['selectedFacilitator']);

        $message = 'Could not Create Facilitator Item';
        $alert_class = 'alert-danger';

        if(FacilitatorItem::create($validatedData)){
            $message = 'Facilitator Item Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('facilitator-item');
    }

    // public static function getAllFacilitatorItems()
    // {
    //     $activeFacilitatorsItem = FacilitatorItem::where('active', 1)->count();
    //     $inactiveFacilitatorsItem = FacilitatorItem::where( 'active','=',0)->count();
    //     $facilitators_item['Active_Facilitator_items'] = $activeFacilitatorsItem;
    //     $facilitators_item['Inactive_Facilitator_items'] = $inactiveFacilitatorsItem;

    //     return json_encode($facilitators_item);
    // }

    public function render()
    {
        # $this->facilitators = Facilitator::all();
        $this->facilitators = Facilitator::where('active',1)->get();
        // $facilitatorItems = Create::getAllFacilitatorItems();
        return view('livewire.facilitator-item.create');
    }
}
