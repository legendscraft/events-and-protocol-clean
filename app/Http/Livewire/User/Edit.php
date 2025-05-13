<?php

namespace App\Http\Livewire\User;

use Carbon\Carbon;
use App\Models\Role;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;

class Edit extends Component
{
    public $last_name;
    public $other_names;
    public $email;
    public $username;
    public $gender;
    public $user_type;
    public $address;
    public $number;
    public $city;
    public $ZIP;
    public $user;
    public $selected_role;
    public $departments;
    public $department; 

    public $roles;

    public function mount($id)
    {
        $this->roles = Role::all();
        if (!Auth::user()->hasRole('Admin') && !Auth::user()->hasRole('EventsAdmin')) {
            return redirect()->to('/dashboard');
        }
        $this->departments = \App\Models\Department::where('active', 1)->get();

        $this->user = User::find($id);
        $this->last_name = $this->user->last_name;
        $this->other_names = $this->user->other_names;
        $this->email = $this->user->email;
        $this->username = $this->user->username;
        $this->gender = $this->user->gender;
        $this->address = $this->user->address;
        $this->number = $this->user->number;
        $this->city = $this->user->city;
        $this->user_type = $this->user->user_type;
        $this->ZIP = $this->user->ZIP;
        $this->selected_role = $this->user->roles->first()?->id;

        $userDepartment = DB::table('user_department')->where('user_id', $this->user->id)->first();
        if ($userDepartment) {
            $this->department = $userDepartment->department_id;
        }
    }

    public function update()
    {
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $this->user_type = (string) $this->user_type;

        $this->validate([
            'last_name' => ['required', 'string', 'max:255'],
            'other_names' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $this->user->id],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $this->user->id],
            'gender' => ['required', 'string', 'max:255'],
            'user_type' => ['required', 'string', 'max:255'],
            'address' => ['max:255'],
            'number' => ['max:255'],
            'city' => ['max:255'],
            'ZIP' => ['max:255'],
            'selected_role' => ['required'],
            'department' => ['required'],
        ]);

        $updateArray = [
            'last_name' => $this->last_name,
            'other_names' => $this->other_names,
            'email' => $this->email,
            'username' => $this->username,
            'gender' => $this->gender,
            'user_type' => $this->user_type,
            'address' => $this->address,
            'number' => $this->number,
            'city' => $this->city,
            'ZIP' => $this->ZIP,
            'created_by' => auth()->user()->id,
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        ];

        $findUser = User::where('username', $this->username)->where('id', '!=', $this->user->id)->first();
        if (!is_null($findUser)) {
            unset($updateArray['username']);
        }

        $message = 'Failed to Update User';
        $alert_class = 'alert-danger';

        if (User::where('id', $this->user->id)->update($updateArray)) {
            $this->user->roles()->sync([$this->selected_role]);

            $department = \App\Models\Department::where(function($q) {
                $q->where('id', $this->department)
                  ->orWhere('dept_abbr', $this->department)
                  ->orWhere('dept_name', $this->department);
            })->where('active', 1)->first();

            if ($department) {
                $existing = DB::table('user_department')
                    ->where('user_id', $this->user->id)
                    ->first();

                if ($existing) {
                    DB::table('user_department')
                        ->where('user_id', $this->user->id)
                        ->update(['department_id' => $department->id]);
                } else {
                    DB::table('user_department')->insert([
                        'user_id' => $this->user->id,
                        'department_id' => $department->id
                    ]);
                }
            }

            $message = 'User Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
        return redirect('users');
    }
    public function render(): View|Application|Factory|\Illuminate\Contracts\Foundation\Application
    {

        return view('livewire.user.edit');
    }
}
