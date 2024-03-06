<?php

namespace App\Http\Livewire\Report;

namespace App\Http\Livewire\Report;

use App\Models\Venue;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EventVenue extends Component
{
    public $selectedYear;
    public function render()
    {
        $venueEvents = DB::table('events')
            ->join('venues', 'events.venue', '=', 'venues.id')
            ->select('venues.name as venue_name', DB::raw('COUNT(events.id) as event_count'))
            ->groupBy('venues.name')
            ->orderByDesc('event_count')
            ->limit(10)
            ->get();

        $labels = $venueEvents->pluck('venue_name');
        $data = $venueEvents->pluck('event_count');

        return view('livewire.report.event-venue', [
            'labels' => $labels,
            'data' => $data,
        ]);
    }
    public function updatedSelectedYear()
    {
        $this->emit('filterUpdated', ['selectedYear' => $this->selectedYear]);
    }
}

