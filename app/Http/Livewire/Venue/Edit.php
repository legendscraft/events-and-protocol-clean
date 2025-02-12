<?php

namespace App\Http\Livewire\Venue;

use App\Models\Role;
use App\Models\VenueApproval;
use Carbon\Carbon;
use App\Models\Venue;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use App\Models\VenueArea;

class Edit extends Component
{

    public $venues;
    public $venueAreas;
    public $venue_area;
    public $name;
    public $description;
    public $capacity;
    public $requires_approval;
    public $requires_notification;
    public $min_booking_hours;
    public $active;
    public $assigned_venue_approver;

    public function mount($id)
    {
        if (!Auth::user()->hasRole('Admin') && !Auth::user()->hasRole('EventsAdmin')) {
            return redirect()->to('/dashboard');
        }

        $this->venues = Venue::find($id);
        $this->venue_area = $this->venues->venue_area;
        $this->name = $this->venues->name;
        $this->description = $this->venues->description;
        $this->capacity = $this->venues->capacity;
        $this->active = $this->venues->active;
        $this->requires_approval = $this->venues->requires_approval;
        $this->requires_notification = $this->venues->requires_notification;
        $this->min_booking_hours = $this->venues->min_booking_hours;
        $this->venueAreas = VenueArea::Where('active',1)->get();
    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'name' => 'required|min:1|max:255',
            'description' => 'max:255',
            'capacity' => 'required|max:15',
            'requires_approval' => 'required|max:15',
            'requires_notification' => 'required',
            'min_booking_hours' => 'required',
            'venue_area' => 'required',
            'active' => 'required',
            'assigned_venue_approver' => 'max:255',
        ]);

        // No need to toggle the location property as it's handled directly in the Blade view

        $updateArray = [
            'name' => $validatedData['name'],
            'venue_area' => $validatedData['venue_area'],
            'description' => $validatedData['description'],
            'capacity' => $validatedData['capacity'],
            'requires_approval' => $validatedData['requires_approval'],
            'requires_notification' => $validatedData['requires_notification'],
            'min_booking_hours' => $validatedData['min_booking_hours'],
            'active' => $validatedData['active'],
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        ];

        $message = 'Failed to Update Venue';
        $alert_class = 'alert-danger';

        if (Venue::where('id', $this->venues->id)->update($updateArray)) {
            $message = 'Venue Updated Successfully';
            $alert_class = 'alert-success';

            if (!empty($validatedData['assigned_venue_approver'])) {
                $venueApproverData = [
                    'venue_id' => $this->venues->id,
                    'approver_id' => $validatedData['assigned_venue_approver'],
                    'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
                    'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                    'active' => 1,
                    'created_by' => auth()->user()->id,
                ];

                if (VenueApproval::where(['venue_id' => $this->venues->id, 'approver_id' => $validatedData['assigned_venue_approver'], 'active' => 1])->first()) {
                    # Do nothing
                    // VenueApproval::create($venueApproverData);
                } else if(VenueApproval::where(['venue_id' => $this->venues->id, 'approver_id' => $validatedData['assigned_venue_approver'], 'active' => 0])->first()){

                    VenueApproval::where(['venue_id' => $this->venues->id, 'approver_id' => $validatedData['assigned_venue_approver']])->update(['active' => 1]);
                    // VenueApproval::create($venueApproverData);
                } else {
                    VenueApproval::create($venueApproverData);
                }
            }
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        return redirect('venue');
    }

    public function render()
    {
        # Get all existing approvers of this venue
        $venueApprovers = VenueApproval::where(['venue_approvers.venue_id' => $this->venues->id, 'venue_approvers.active' => 1])
            ->join('users', 'venue_approvers.approver_id', '=', 'users.id')
            ->join('user_department', 'users.id', '=', 'user_department.user_id')
            ->join('departments', 'user_department.department_id', '=', 'departments.id')
            ->get(array(
                'users.id',
                'users.username',
                'users.email',
                'users.other_names',
                'users.last_name',
                'departments.dept_name',
            ));


        # Get the role that is assigned to the Events Admin
        $eventsAdminRole = Role::where('name', 'EventsAdmin')->first();
        $eventAdmins = [];
        if($eventsAdminRole){
            $eventAdmins = DB::table('role_user')
                ->where(['role_user.role_id' => $eventsAdminRole->id, 'users.active' => 1])
                ->join('users', 'role_user.user_id', '=', 'users.id')
                ->join('user_department', 'users.id', '=', 'user_department.user_id')
                ->join('departments', 'user_department.department_id', '=', 'departments.id')
                ->get([
                    'users.id',
                    'users.username',
                    'users.email',
                    'users.other_names',
                    'users.last_name',
                    'departments.dept_name',
                ]);
        }

        $Venues = Create::getAllVenues();
        $venueAreas = VenueArea::all()->where('active', '=' , 1 );
        return view('livewire.venue.edit',compact('Venues','venueAreas', 'venueApprovers', 'eventAdmins'));
    }
}
