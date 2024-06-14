<?php

namespace App\Http\Livewire\GuestUser;

use Livewire\Component;
use App\Models\Event;
use App\Models\Payment;
use App\Models\EventGuest;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\MpesaController;
use Symfony\Component\Uid\Ulid;
use Illuminate\Support\Facades\Mail;
use App\Mail\GuestNotification;

class Show extends Component
{
    public $first_name;
    public $last_name;
    public $phone;
    public $email;
    public $id_passport_no;
    public $event_id;
    public $consent;
    public $amount;
    protected $event;

    protected $rules = [
        'first_name' => 'required',
        'last_name' => 'required',
        'phone' => 'required|numeric',
        'email' => 'required|email',
        'id_passport_no' => 'nullable',
        'consent' => 'nullable',
    ];

    public function mount($id)
    {
        $this->event_id = $id;
        $this->loadEvent($id);
    }
    public function render()
    {
        $event = $this->event;
        $eventCharges = DB::table('event_category_event')
                    ->join('events', 'event_category_event.event_id', '=', 'events.id')
                    ->join('event_categories', 'event_category_event.event_category_id', '=', 'event_categories.id')
                    ->where('events.id', $this->event->id)
                    ->get(['event_category_event.registration_charge as charges',
                           'event_categories.name as category_name',
                           'events.title as title']);

        return view('livewire.guest-user.show', compact('event','eventCharges'));
    }



    public function submitForm()
    {
        $validatedData = $this->validate();
        $validatedData['event_id'] = $this->event_id;
        $validatedData['ulid'] = Ulid::generate();
        $message = "Event registration successful!";
        $alert_class = 'alert-success';
        if($this->event->has_registration_fees){
            DB::beginTransaction();
            try {
                $mpesaController = new MpesaController();
                $event_guest = EventGuest::firstOrcreate(['email'=>$this->email, 'event_id'=>$this->event_id],$validatedData);
                $successful = $mpesaController->initiateSTKPush($this->phone, $this->amount, $event_guest->id, $this->event->id);
                DB::commit();
                $message = "An Mpesa prompt has been sent to your phone number. Your receipt for reference is CEMS-$event_guest->id.";
                $alert_class = 'alert-success';

            } catch (\Throwable $th) {
                DB::rollBack();
                $message  = $th->getMessage();
                $alert_class = 'alert-danger';
            }

        } else {
            $event_guest = EventGuest::firstOrcreate(['email'=>$this->email, 'event_id'=>$this->event_id],$validatedData);
            Mail::to($event_guest)->send(new GuestNotification($this->event, $event_guest));
            $message = "Event registration successful! Your receipt is CEMS-$event_guest->id.";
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
