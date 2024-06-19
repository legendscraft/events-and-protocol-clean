<?php

namespace App\Http\Livewire\GuestUser;

use App\Models\Event;
use App\Models\Payment;
use Livewire\Component;
use App\Models\EventGuest;
use App\Mail\GuestNotification;
use Symfony\Component\Uid\Ulid;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\MpesaController;
use Illuminate\Support\Facades\Log;

class Show extends Component
{
    public $first_name;
    public $last_name;
    public $phone;
    public $email;
    public $id_passport_no;
    public $event_id;
    public $category;
    public $username;
    public $password;
    public $authenticated = false;
    public $consent;
    public $amount = 1;
    protected $event;
    public $eventCharges = [];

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
        $eventCharges = $this->eventCharges;
        return view('livewire.guest-user.show', compact('event', 'eventCharges'));
    }

    public function selectCategory($category_name)
    {
        if (!$category_name) {
            session()->flash('auth-message', 'Invalid category selected.');
            return;
        }

        $this->category = $category_name;

        if (in_array($category_name, ['Staff Events', 'Student Events'])) {
            $this->dispatchBrowserEvent('show-auth-modal');
        } else {
            $this->dispatchBrowserEvent('show-register-modal');
        }
    }

    public function authenticate()
    {
        if (!$this->event) {
            session()->flash('auth-message', 'Event not found.');
            return redirect()->to("/guest/events/{$this->event_id}")->with('auth-message', 'Invalid Credentials'); // Redirect to refresh the page
        }

        $ldap_host = env("LDAP_HOST");
        $ldap_domain = env("STRATHMORE_DOMAIN");
        $ldap_std_domain = env("STUDENTS_DOMAIN");

        $isStudentEvent = $this->category === 'Student Events';
        $isStaffEvent = $this->category === 'Staff Events';

        if ($isStudentEvent) {
            $ldap_domain = $ldap_std_domain;
        }

        $ad = ldap_connect("ldap://{$ldap_host}") or die('Could not connect to LDAP server.');
        ldap_set_option($ad, LDAP_OPT_PROTOCOL_VERSION, 3);
        ldap_set_option($ad, LDAP_OPT_REFERRALS, 0);

        $bind = @ldap_bind($ad, "{$this->username}@{$ldap_domain}", $this->password);

        if ($bind) {
            if ($isStudentEvent) {
                $user_details_web_service = file_get_contents(env('STUDENT_DATASERVICE_URL') . $this->username);
                $user_details = json_decode($user_details_web_service);
                $this->first_name = $user_details->otherNames;
                $this->last_name = $user_details->surname;
                $this->email = $user_details->email;
            } elseif ($isStaffEvent) {
                $user_details_web_service = file_get_contents(env('STAFF_DATASERVICE_URL') . $this->username);
                $user_details = json_decode($user_details_web_service);
                $this->first_name = $user_details->firstName . ' ' . $user_details->middleName;
                $this->last_name = $user_details->lastName;
                $this->email = $user_details->email;
            } else {
                session()->flash('auth-message', 'Invalid event category.');
                return;
            }

            // Check if the user is already registered for the event
            $existing_registration = EventGuest::where('email', $this->email)
                ->where('event_id', $this->event_id)
                ->first();

            if ($existing_registration) {
                session()->flash('auth-message', 'You have already registered for this event.');
                return;
            }

            $this->authenticated = true;
            $this->dispatchBrowserEvent('show-register-modal');
        } else {
            session()->flash('auth-message', 'Authentication failed. Please try again.');
        }

        ldap_close($ad);
    }

    public function submitForm()
    {
        $validatedData = $this->validate();
        $validatedData['event_id'] = $this->event_id;
        $validatedData['ulid'] = Ulid::generate();
        $message = "Event registration successful!";
        $alert_class = 'alert-success';

        if ($this->event->has_registration_fees) {
            DB::beginTransaction();
            try {
                $mpesaController = new MpesaController();
                $event_guest = EventGuest::firstOrCreate(['email' => $this->email, 'event_id' => $this->event_id], $validatedData);
                $successful = $mpesaController->initiateSTKPush($this->phone, $this->amount, $event_guest->id, $this->event->id);
                DB::commit();
                $message = "An Mpesa prompt has been sent to your phone number. Your receipt for reference is CEMS-$event_guest->id.";
                $alert_class = 'alert-success';
            } catch (\Throwable $th) {
                DB::rollBack();
                $message = $th->getMessage();
                $alert_class = 'alert-danger';
            }
        } else {
            $event_guest = EventGuest::firstOrCreate(['email' => $this->email, 'event_id' => $this->event_id], $validatedData);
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

        if ($this->event) {
            $this->eventCharges = DB::table('event_category_event')
                ->join('events', 'event_category_event.event_id', '=', 'events.id')
                ->join('event_categories', 'event_category_event.event_category_id', '=', 'event_categories.id')
                ->where('events.id', $this->event->id)
                ->get(['event_category_event.registration_charge as charges',
                       'event_categories.name as category_name',
                       'events.title as title'])
                ->toArray(); // Convert to array of objects
        } else {
            session()->flash('message', 'Event not found.');
        }
    }

}
