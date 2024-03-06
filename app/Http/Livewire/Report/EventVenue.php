<?php

namespace App\Http\Livewire\Report;

use App\Models\Venue;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EventVenue extends Component
{
    public function render()
    {
        $venueEvents = DB::table('events')
            ->select('venue', DB::raw('COUNT(id) as event_count'))
            ->groupBy('venue')
            ->orderByDesc('event_count')
            ->limit(10)
            ->get();

        $labels = $venueEvents->pluck('venue');
        $data = $venueEvents->pluck('event_count');

        return view('livewire.report.event-venue', [
            'labels' => $labels,
            'data' => $data,
        ]);
    }
}
