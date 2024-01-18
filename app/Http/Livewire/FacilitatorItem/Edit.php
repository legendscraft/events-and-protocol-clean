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
    public $units;
    public $description;
    public $active;
    public $facilitators;
    public $facilitator_id;

    public function mount($id)
    {
        /*if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
            return redirect('dashboard');
        }*/

        $this->facilitator_item = FacilitatorItem::find($id);
        $this->name = $this->facilitator_item->name;
        $this->units = $this->facilitator_item->units;
        $this->description = $this->facilitator_item->description;
        $this->active = $this->facilitator_item->active;
        $this->facilitators = Facilitator::where('active',1)->get();
        # $this->facilitators = Facilitator::all();
        $this->facilitator_id = $this->facilitator_item->facilitator_id;
        # $this->selectedFacilitators = $this->facilitator_item->facilitators->last()?->id;
    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'facilitator_id' => 'required',
            'name' => 'required|min:1|max:255',
            'units' => 'max:255',
            'description' => 'nullable',
        ]);

        if ($this->active) {
            $validatedData['active'] = 1;
        } else {
            $validatedData['active'] = 0;
        }

        $updateArray = [
            'facilitator_id' => $validatedData['facilitator_id'],
            'name' => $validatedData['name'],
            'units' => $validatedData['units'],
            'description' => $validatedData['description'],
            'created_by' => auth()->user()->id,
            'active' => $validatedData['active'],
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
        return redirect()->route('edit-facilitator-item', $this->facilitator_item->id);
    }

    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|Factory|\Illuminate\Contracts\Foundation\Application
    {
        $facilitatorItems = Create::getAllFacilitatorItems();
        return view('livewire.facilitator-item.edit', compact('facilitatorItems'));
    }
}
