<?php

namespace App\Http\Livewire\GuestUser;

use Livewire\Component;
use App\Models\EventGuest;
class Receipt extends Component
{
    public $receiptNo;
    public $searchResults;

    protected $rules = [
        'receiptNo' => 'required'
    ];
    public function search()
    {
        $this->validate();
        $this->searchResults = EventGuest::where('ulid', $this->receiptNo)->with('payment')->with('event')->first();
    }
    public function render()
    {
        return view('livewire.guest-user.receipt');
    }
}
