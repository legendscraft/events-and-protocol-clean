<?php

namespace App\Http\Livewire\EventSubCategory;

use App\Models\EventCategory;
use App\Models\EventSubCategory;
use Illuminate\Support\Str;
use Livewire\Component;

class Create extends Component
{
    public $name;
    public $description;
    public $active;

    public function submit()
    {
        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'active' => 'required',
        ]);

        $validatedData['ulid'] = (string) Str::ulid();

        $message = 'Failed to Create Event SubCategory';
        $alert_class = 'alert-danger';

        if(EventSubCategory::create($validatedData)){
            $message = 'Event SubCategory Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('event-subcategory');
    }

    public function render()
    {
        $event_subcategories = Create::getAllEventSubCategories();
        return view('livewire.event-sub-category.create', compact('event_subcategories'));
    }

    public static function getAllEventSubCategories()
    {
        $activeEventSubCategories = EventSubCategory::where( 'active','=',1)->count();
        $inactiveEventSubCategories = EventSubCategory::where( 'active','=',0)->count();
        $event_subcategories['Active_EventCategories'] = $activeEventSubCategories;
        $event_subcategories['Inactive_EventCategories'] = $inactiveEventSubCategories;

        return json_encode($event_subcategories);
    }
}
