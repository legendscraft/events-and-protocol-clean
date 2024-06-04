<?php

namespace App\Http\Livewire\EventSubCategory;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\EventCategory;
use App\Models\EventSubCategory;

class Edit extends Component
{
    public $event_subcategory;
    public $name;
    public $description;
    public $active;
    public $event_category_id;

    public function mount($id)
    {
        $this->event_subcategory = EventSubCategory::find($id);
        $this->event_category_id = $this->event_subcategory->event_category_id;
        $this->name = $this->event_subcategory->name;
        $this->description = $this->event_subcategory->description;
        $this->active = $this->event_subcategory->active;
    }

    public function update()
    {
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'event_category_id' => 'required',
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'active' => 'required'
        ]);

        if($this->active){
            $validatedData['active'] = 1;
        }else{
            $validatedData['active'] = 0;
        }

        $updateArray = array(
            'event_category_id' => $validatedData['event_category_id'],
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))

        );

        $findEventSubCategory = EventSubCategory::where('name',$validatedData['name'])->first();
        if(!is_null($findEventSubCategory)){
            unset($updateArray['name']);
        }

        $message = 'Failed to Update Event Sub Category';
        $alert_class = 'alert-danger';
        $event_subcategories = Create::getAllEventSubCategories();

        if(EventSubCategory::where('id',$this->event_subcategory->id)->update($updateArray)){
            $message = 'Event Category Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        return redirect('event-subcategory');
    }

    public function render()
    {
        $event_categories = EventCategory::orderBy('name')->get();
        $event_subcategories = Create::getAllEventSubCategories();
        return view('livewire.event-sub-category.edit', compact('event_subcategories','event_categories'));
    }
}
