<?php

namespace App\Http\Livewire\EventCategory;

use App\Models\EventCategory;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $event_categories = $this->getAllEventCategories();
        return view('livewire.event-category.index', compact('event_categories'));
    }

    public static function getAllEventCategories()
    {
        return EventCategory::all();
    }
}
