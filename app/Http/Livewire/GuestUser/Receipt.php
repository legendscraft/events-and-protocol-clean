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
    public function extractId($string)
    {
        $id = null;
        if (preg_match('/-(\d+)$/', $string, $matches)) {
            $id = $matches[1];
        }
        return $id;
    }
    public function search()
    {
        $this->validate();
        $cemsId = $this->extractId($this->receiptNo);
        $this->searchResults = EventGuest::where('id', $cemsId)->with(['payments', 'event'])->first();
    }
    public function render()
    {
        return view('livewire.guest-user.receipt');
    }
}
