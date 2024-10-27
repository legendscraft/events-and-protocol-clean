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
    public $startDate;
    public $endDate;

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

        if (!is_null($this->selectedCategory)) {
            $query->where('events.event_category', $this->selectedCategory);
        }

        if (!empty($this->searchQuery)) {
            $query->where(function ($q) {
                $q->where('events.title', 'like', '%' . $this->searchQuery . '%')
                  ->orWhere('venues.name', 'like', '%' . $this->searchQuery . '%');
            });
        }

        if ($this->startDate) {
            $query->where('events.start', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->where('events.start', '<=', $this->endDate);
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

    public function resetFilters()
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->selectedCategory = null;
        $this->searchQuery = '';
        $this->resetPage();
    }
    public function selectCategory($categoryId)
    {
        $this->selectedCategory == $categoryId ? $this->selectedCategory = null : $this->selectedCategory = $categoryId;
    }
}
