<?php

namespace App\Http\Livewire\GuestUser;

use Livewire\Component;
use App\Models\Event;
use App\Models\Payment;
use App\Models\EventGuest;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Uid\Ulid;

class Show extends Component
{
    public $first_name;
    public $last_name;
    public $phone;
    public $email;
    public $id_passport_no;
    public $event_id;
    protected $event;

    protected $rules = [
        'first_name' => 'required',
        'last_name' => 'required',
        'phone' => 'required|numeric',
        'email' => 'required|email',
        'id_passport_no' => 'nullable',
    ];

    public function mount($id)
    {
        $this->event_id = $id;
        $this->loadEvent($id);
    }
    public function render()
    {
        $event = $this->event;
        return view('livewire.guest-user.show', compact('event'));
    }

    public function submitForm()
    {
        $validatedData = $this->validate();
        $validatedData['event_id'] = $this->event_id;
        $validatedData['ulid'] = Ulid::generate(); 
        $message = "Event registration successful!";
        $alert_class = 'alert-success';
        if($this->event->has_registration_fees){
            $event_guest = EventGuest::firstOrcreate(['email'=>$this->email, 'event_id'=>$this->event_id],$validatedData);
            $payment = Payment::create([
                'ulid'=>Ulid::generate(),
                'guest_id'=>$event_guest->id,
                'event_id'=>$this->event->id,
                'amount'=>1000,
            ]);
            $message = "Event paid for successfully! Your receipt is $event_guest->ulid.";
            $alert_class = 'alert-success';
        } else {
            $event_guest = EventGuest::firstOrcreate(['email'=>$this->email, 'event_id'=>$this->event_id],$validatedData);
            $message = "Event registration successful! Your receipt is $event_guest->ulid.";
            $alert_class = 'alert-success';
        }
        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        return redirect()->to("/guest/events/$this->event_id");
    }
    public function updated($propertyName)
    {
        $this->loadEvent($this->event_id);
    }

    protected function loadEvent($id)
    {
        $this->event = DB::table('events')
            ->select('events.*', 'departments.dept_name', 'venues.name')
            ->leftJoin('departments', 'events.event_department', '=', 'departments.id')
            ->leftJoin('venues', 'events.venue', '=', 'venues.id')
            ->where('events.id', '=', $id)
            ->first();
    }
}
