<?php

namespace App\Http\Livewire\EventCategory;

use App\Models\EventCategory;
use App\Models\EventSubCategory;
use Illuminate\Support\Str;
use Livewire\Component;

class Create extends Component
{
    public $name;
    public $description;
    public $active;
    public $selectedSubcategories = [];

    public function submit()
    {
        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'required|max:255',
            'active' => 'required',
        ]);

        // Generate ULID for the event category
        $validatedData['ulid'] = (string) Str::ulid();

        $message = 'Failed to Create Event Category';
        $alert_class = 'alert-danger';

        // Create the event category
        $eventCategory = EventCategory::create($validatedData);

        if ($eventCategory) {
            // Attach selected subcategories with the event category
            $eventCategory->eventSubcategories()->attach($this->selectedSubcategories);

            $message = 'Event Category Created Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);

        return redirect('event-category');
    }

    public function render()
    {
        // Fetch distinct subcategories with IDs
        // Fetch only active subcategories
        $event_subcategories = EventSubCategory::select('id', 'name')
            ->where('active', '=', 1)
            ->distinct()
            ->orderBy('name')
            ->get();
        $event_categories = self::getAllEventCategories();

        return view('livewire.event-category.create', compact('event_categories', 'event_subcategories'));
    }

    public static function getAllEventCategories()
    {
        $activeEventCategories = EventCategory::where('active', '=', 1)->count();
        $inactiveEventCategories = EventCategory::where('active', '=', 0)->count();
        $event_categories['Active_EventCategories'] = $activeEventCategories;
        $event_categories['Inactive_EventCategories'] = $inactiveEventCategories;

        return json_encode($event_categories);
    }
}
