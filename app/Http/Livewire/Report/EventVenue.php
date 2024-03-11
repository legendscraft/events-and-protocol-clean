<?php

namespace App\Http\Livewire\Report;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EventVenue extends Component
{
    public $selectedYear;

    public $labels;

    public $data;

    protected $listeners = ['filterUpdated' => 'updateSelectedYear', 'refresh' => '$refresh'];

    public function mount()
    {
        $this->selectedYear = now()->year;
    }

    public function loadData($year)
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

        $this->labels = $labels;
        $this->data = $data;

    }


    public function render()
    {
        $this->loadData($this->selectedYear);

        return view('livewire.report.event-venue', [
            'labels' => $this->labels,
            'data' => $this->data,
        ]);
    }
    public function updateSelectedYear($value)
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
        $this->dispatchBrowserEvent('year-updated', ['year' => $this->selectedYear, 'labels' => $labels, 'data' => $data]);
//        $this->emitSelf('refresh');
    }
}

