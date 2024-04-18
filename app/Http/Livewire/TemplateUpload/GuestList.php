<?php

namespace App\Http\Livewire\TemplateUpload;

use App\Models\Guest;
use Livewire\Component;

class GuestList extends Component
{
    public $guests;

    public $filterYear;


    public function mount()
    {
        $this->guests = Guest::all(); // Load all guests initially
    }

    public function filterByYear()
    {
        if ($this->filterYear) {
            $this->guests = Guest::whereYear('created_at', $this->filterYear)->get();
        } else {
            $this->guests = Guest::all(); // Show all guests if no year selected
        }
    }

    public function getGuests() {
        $guests = Guest::with('event')
        ->get()
            ->groupBy('event.title');

        return view('your-view', ['guests' => $guests]);
    }    public function render()
    {
        $years = Guest::selectRaw('YEAR(created_at) year')->distinct()->orderBy('year', 'desc')->pluck('year');

        return view('livewire.template-upload.guest-list', compact('years'));
    }
}
