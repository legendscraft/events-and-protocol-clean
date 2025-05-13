<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Create extends Component
{
    public $last_name;
    public $other_names;
    public $email;
    public $username;
    public $gender;
    public $departments;
    public $department; // <-- Added this property to fix the error
    public $user_type;
    public $address;
    public $number;
    public $city;
    public $ZIP;
    public $selected_role;
    // public $department;
    # public $group;

    public function mount()
    {
        if (!Auth::user()->hasRole('Admin')) {
            return redirect()->to('/dashboard');
        }
        $this->departments = \App\Models\Department::where('active',1)->get();
        // dd($this->departments);
    }

    public function submit()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        # dd($this);
        $validatedData = $this->validate([
            'last_name' => ['required', 'string', 'max:255'],
            'other_names' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'gender' => ['required', 'string', 'max:255'],
            'department' => ['required'], // <-- Validate department
            'user_type' => ['required', 'string', 'max:255'],
            'address' => ['max:255'],
            'number' => ['max:255'],
            'city' => ['max:255'],
            'ZIP' => ['max:255'],
            'selected_role' => ['required'],
//            'group' => ['max:255']
        ]);

        $roles = \App\Http\Livewire\Role\Index::getAllRoles();
        # $groups = \App\Models\Group::where('active',1)->get();

        if($validatedData['selected_role'] == 4 || $validatedData['selected_role'] == 5){
//            if(is_null($validatedData['group'])){
//                $this->addError('group','Users with GroupHoD or CaseAdmin Role must assigned a group');
//                # return back()->with([$roles,$groups]);
//            }
//                return back()->with($roles);

        }

        if(!is_null($validatedData['number']) && User::where('number', '=', $validatedData['number'])->first()){
            $this->addError('number','The number is already taken');
            # return back()->with([$roles,$groups]);
            return back()->with($roles);
        }

        $validatedData['created_by'] = auth()->user()->id;
        $validatedData['password'] = Hash::make($validatedData['email'] );
        # $assignedGroup = $validatedData['group'];
        $assignedRole = $validatedData['selected_role'];
        $is_group_hod = 0;
        if($assignedRole == 4){ $is_group_hod = 1; }
        unset($validatedData['selected_role']);
        # unset($validatedData['group']);

        $message = 'Could not Create User';
        $alert_class = 'alert-danger';

        # Create User
        if(\App\Models\User::create($validatedData)){
            # Get the Created User id
            $userID = User::where('username', '=', $validatedData['username'])->value('id');

            # Assign a Role
            $user = User::find($userID);
            $user->attachRole($assignedRole);

            // Insert into user_department table by comparing dept_name
            $department = \App\Models\Department::where([
                'dept_name' => $this->department,
                'active' => 1
            ])->first();

            if ($department) {
                $userDepartment = [
                    'user_id' => $user->id,
                    'department_id' => $department->id
                ];
                DB::table('user_department')->insert($userDepartment);
            }

            # Add to the user_group table, if they are Group HOD's or a Incident Admin
            /*if($assignedRole == 4 || $assignedRole == 5) {
                $user_group = array('user_id' => $userID, 'group_id' => $assignedGroup, 'is_group_hod' => $is_group_hod);
                DB::table('user_group')->insert($user_group);
            }*/
            $message = 'User Created Successfully';
            $alert_class = 'alert-success';
            session()->flash('message', $message);
            session()->flash('alert-class', $alert_class);
            return redirect()->intended('/edit-user/'.$userID);
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        # return back()->with([$roles,$groups]);
        return back()->with($roles);
    }

    public function render()
    {
        $roles = \App\Http\Livewire\Role\Index::getAllRoles();
        // $departments = \App\Models\Department::where('active',1)->get();
        # $groups = \App\Models\Group::where('active',1)->get();
        # return view('livewire.user.create',compact('roles','groups'));
        return view('livewire.user.create',compact('roles'));
    }
}
