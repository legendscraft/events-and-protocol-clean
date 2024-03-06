<?php

namespace App\Http\Livewire\Report;

use App\Models\Event;
use Livewire\Component;

class EventLocation extends Component
{
    public $selectedYear;

    public $internalEventsCount;
    public $externalEventsCount;

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->internalEventsCount = Event::whereNull('external_venue_details')->count();
        $this->externalEventsCount = Event::whereNotNull('external_venue_details')->count();
    }

    public function render()
    {
        $this->loadData();
        return view('livewire.report.event-location', [
            'internalEventsCount' => $this->internalEventsCount,
            'externalEventsCount' => $this->externalEventsCount,
        ]);
    }

    public function updatedSelectedYear()
    {
        $this->emit('filterUpdated', ['selectedYear' => $this->selectedYear]);
    }
}
