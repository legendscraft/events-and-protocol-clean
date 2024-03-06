<?php

namespace App\Http\Livewire\Report;

use App\Models\Event;
use App\Models\Guest;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;

class CombinedReport extends Component
{
    public $currentYear;
    public $eventCount;
    public $totalGuests;
    public $activeUsers;

    public function mount()
    {
        $this->currentYear = Carbon::now()->year;
        $this->loadData();
    }

    public function loadData()
    {
        // Load data based on the selected year
        $this->eventCount = Event::whereYear('created_at', $this->currentYear)->count();
        $this->totalGuests = Guest::whereYear('created_at', $this->currentYear)->count();
        $this->activeUsers = User::where('active', 1)->count();
    }

    public function render()
    {
        return view('livewire.report.combined-report');
    }
}
