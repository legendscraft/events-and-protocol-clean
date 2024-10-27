<?php
namespace App\Http\Livewire\GuestUser;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Events extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $searchQuery = '';
    public $startDate;
    public $endDate;

    public function render()
    {
        $query = DB::table('events')
            ->join('venues', 'events.venue', '=', 'venues.id')
            ->where('events.approved', 1)
            ->where('events.start', '>=', now())
            ->orderBy('events.start', 'asc');

        if (!empty($this->searchQuery)) {
            $query->where(function($query) {
                $query->where('events.title', 'like', '%' . $this->searchQuery . '%')
                    ->orWhere('venues.name', 'like', '%' . $this->searchQuery . '%');
            });
        }

        if ($this->startDate) {
            $query->where('events.start', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->where('events.start', '<=', $this->endDate);
        }

        $events = $query->select('events.id', 'events.title', 'events.has_registration_fees', 'events.start', 'events.no_of_attendees', 'venues.name')
            ->paginate(12);

        foreach ($events as $event) {
            $registeredGuestsCount = DB::table('event_guests')
                ->where('event_id', $event->id)
                ->count();
            $event->availableSpots = $event->no_of_attendees - $registeredGuestsCount;
        }
        return view('livewire.guest-user.events', compact('events'));
    }

    public function filterEvents()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->startDate = null;
        $this->endDate = null;
        $this->searchQuery = '';
        $this->resetPage();
    }
}

