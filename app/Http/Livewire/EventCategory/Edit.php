<?php

namespace App\Http\Livewire\EventCategory;

use App\Models\EventCategory;
use App\Models\EventSubCategory;
use Carbon\Carbon;
use Livewire\Component;

class Edit extends Component
{
    public $selectedSubcategories = [];
//    public $associatedSubcategories = [];
    public $event_category;
    public $name;
    public $description;
    public $active;


    public function mount($id)
    {
        $this->event_category = EventCategory::find($id);
        $this->name = $this->event_category->name;
        $this->description =  $this->event_category->description;
        $this->active =  $this->event_category->active;

        // Check if event_category has associated subcategories
        if ($this->event_category->eventSubcategories) {
            // If so, fetch the IDs of associated subcategories
            $this->selectedSubcategories = $this->event_category->eventSubcategories->pluck('id')->toArray();
        } else {
            // If not, initialize $selectedSubcategories as an empty array
            $this->selectedSubcategories = [];
        }
//        dd($this->selectedSubcategories);
    }

    public function update()
    {
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'active' => 'required',
            'selectedSubcategories' => 'array',
        ]);

        if($this->active){
            $validatedData['active'] = 1;
        }else{
            $validatedData['active'] = 0;
        }

        $updateArray = array(
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))

        );

        $findEventCategory = EventCategory::where('name',$validatedData['name'])->first();
        if(!is_null($findEventCategory)){
            unset($updateArray['name']);
        }

        $message = 'Failed to Update Event Category';
        $alert_class = 'alert-danger';
        $event_categories = Create::getAllEventCategories();

        if(EventCategory::where('id',$this->event_category->id)->update($updateArray)){
            // Update the associated subcategories
            $this->event_category->eventSubcategories()->sync($this->selectedSubcategories);

            $message = 'Event Category Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('event-category');
    }
    public function render()
    {
        $event_categories = Create::getAllEventCategories();
        // Fetch all associated subcategories of the event category
        $associatedSubcategories = $this->event_category->event_subcategories;
        // Fetch all event subcategories
        $event_subcategories = EventSubCategory::where('active', '=', 1)
            ->orderBy('name')
            ->distinct()
            ->get(['id', 'name', 'description']);
        return view('livewire.event-category.edit', compact('event_categories', 'event_subcategories', 'associatedSubcategories'));
    }
}
