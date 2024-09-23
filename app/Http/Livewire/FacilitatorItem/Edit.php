<?php

namespace App\Http\Livewire\FacilitatorItem;

use App\Models\Facilitator;
use App\Models\FacilitatorItem;
use Carbon\Carbon;
use Illuminate\Console\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Support\Facades\View;
use Livewire\Component;

class Edit extends Component
{

    public $facilitator_item;
    public $name;
    // public $charges;
    public $description;
    public $facilitators;
    public $facilitator_id;
    public $is_sharable;
    public $active;
//    public $outsourced;

    public function mount($id)
    {
        /*if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
            return redirect('dashboard');
        }*/

        $this->facilitator_item = FacilitatorItem::find($id);
        $this->name = $this->facilitator_item->name;
        // $this->charges = $this->facilitator_item->charges;
        $this->description = $this->facilitator_item->description;
        $this->facilitators = Facilitator::where('active',1)->get();
        $this->active = $this->facilitator_item->active;
        # $this->facilitators = Facilitator::all();
        $this->facilitator_id = $this->facilitator_item->facilitator_id;
        $this->is_sharable = $this->facilitator_item->is_sharable;
//        $this->outsourced = $this->facilitator_item->outsourced;
        # $this->selectedFacilitators = $this->facilitator_item->facilitators->last()?->id;
    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'facilitator_id' => 'required',
            'name' => 'required|min:1|max:255',
            'is_sharable' => 'required',
//            'outsourced' => 'required',
            // 'charges' => 'max:255',
            'description' => 'nullable',
        ]);

        if($this->active){
            $validatedData['active'] = 1;
        }else{
            $validatedData['active'] = 0;
        }


        $updateArray = [
            'facilitator_id' => $validatedData['facilitator_id'],
            'name' => $validatedData['name'],
            // 'charges' => $validatedData['charges'],
            'description' => $validatedData['description'],
            'is_sharable' => $validatedData['is_sharable'],
            'active' => $validatedData['active'],
//            'outsourced' => $validatedData['outsourced'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        ];


        $findFacilitatorItem = FacilitatorItem::where('name', $validatedData['name'])->first();
        if (!is_null($findFacilitatorItem)) {
            unset($updateArray['name']);
        }

        $message = 'Failed to Update Facilitator Item';
        $alert_class = 'alert-danger';

        $updatedItem = FacilitatorItem::where('id', $this->facilitator_item->id)->update($updateArray);

        if ($updatedItem) {
            // Attach facilitators
            # FacilitatorItem::find($this->facilitator_item->id)->facilitators()->attach($this->selectedFacilitators);

            $message = 'Facilitator Item Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        // Redirect back to the edit page
        return redirect()->route('facilitator-item', $this->facilitator_item->id);
    }

    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|Factory|\Illuminate\Contracts\Foundation\Application
    {
        // $facilitatorItems = Create::getAllFacilitatorItems();
        return view('livewire.facilitator-item.edit');
    }
}
