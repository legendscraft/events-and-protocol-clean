<?php

namespace App\Http\Livewire\TemplateUpload;

use Livewire\Component;
use App\Models\Event;
use App\Exports\GuestsExport;
use App\Models\EventGuest;
use Maatwebsite\Excel\Facades\Excel;

class GuestList extends Component
{
    public $events;
    public $filterYear;

    public function mount()
    {
        $this->events = Event::has('guests')->with('guests')->get();
    }

    public function filterByYear()
    {
        if ($this->filterYear) {
            $this->events = Event::whereYear('created_at', $this->filterYear)
                                 ->has('guests')
                                 ->with('guests')
                                 ->get();
        } else {
            $this->events = Event::has('guests')->with('guests')->get();
        }
    }

    public function exportGuests($eventId)
    {
        return Excel::download(new GuestsExport($eventId), 'event_guests.xlsx');
    }

    public function render()
    {
        $years = Event::selectRaw('YEAR(created_at) year')->distinct()->orderBy('year', 'desc')->pluck('year');

        return view('livewire.template-upload.guest-list', compact('years'));
    }
}
