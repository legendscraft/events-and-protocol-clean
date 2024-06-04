<?php

namespace App\Http\Livewire\EventSubCategory;

use App\Models\EventSubCategory;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $event_subcategories = $this->getAllEventSubCategories();
        return view('livewire.event-sub-category.index', compact('event_subcategories'));
    }

    public static function getAllEventSubCategories()
    {
        return EventSubCategory::leftJoin('event_categories','event_sub_categories.event_category_id','=','event_categories.id')
            ->get(['event_sub_categories.*','event_categories.name as event_category_name']);
    }
}
