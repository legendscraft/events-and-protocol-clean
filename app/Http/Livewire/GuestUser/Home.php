<?php

namespace App\Http\Livewire\GuestUser;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\EventCategory;
class Home extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $searchQuery = '';
    public $selectedCategory;

    public function mount()
    {
        $this->selectedCategory = null;
    }
    public function render()
    {
        $query = DB::table('events')
            ->join('venues', 'events.venue', '=', 'venues.id')
            ->where('events.approved', 1)
            ->where('events.start', '>=', now())
            ->orderBy('events.start', 'asc');

        $categories = EventCategory::all();
        if ($this->selectedCategory!=null) {
            $subcategoryIds = $categories
            ->firstWhere('id', $this->selectedCategory)
            ->eventSubcategories
            ->pluck('id')
            ->toArray();
            $query->whereIn('events.event_sub_category', $subcategoryIds);
        }
        if (!empty($this->searchQuery)) {
            $query->where('events.title', 'like', '%' . $this->searchQuery . '%');
        }

        $events = $query->select('events.id', 'events.title', 'events.has_registration_fees', 'events.no_of_attendees', 'events.start', 'venues.name')
            ->paginate(12);

        foreach ($events as $event) {
            $registeredGuestsCount = DB::table('event_guests')
                ->where('event_id', $event->id)
                ->count();
            $event->availableSpots = $event->no_of_attendees - $registeredGuestsCount;
        }

        return view('livewire.guest-user.home', compact('events', 'categories'));
    }

    public function filterEvents()
    {
        $this->resetPage();
    }
    public function selectCategory($categoryId)
    {
        $this->selectedCategory == $categoryId ? $this->selectedCategory = null : $this->selectedCategory = $categoryId;
    }
}
