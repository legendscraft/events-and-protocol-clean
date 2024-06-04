<?php

namespace App\Http\Livewire\TemplateUpload;

use Livewire\Component;
use App\Models\Guest;
use App\Models\Event;
use App\Exports\GuestsExport;
use App\Models\EventGuest;
use Maatwebsite\Excel\Facades\Excel;

class GuestList extends Component
{
    public $guests;
    public $filterYear;

    public function mount()
    {
        $this->guests = EventGuest::with('event')->get();
    }

    public function filterByYear()
    {
        if ($this->filterYear) {
            $this->guests = EventGuest::whereYear('created_at', $this->filterYear)->with('event')->get();
        } else {
            $this->guests = EventGuest::with('event')->get(); 
        }
    }

    public function exportGuests($eventId)
    {
        return Excel::download(new GuestsExport($eventId), 'event_guests.xlsx');
    }

    public function render()
    {
        $years = Guest::selectRaw('YEAR(created_at) year')->distinct()->orderBy('year', 'desc')->pluck('year');

        return view('livewire.template-upload.guest-list', compact('years'));
    }
}
