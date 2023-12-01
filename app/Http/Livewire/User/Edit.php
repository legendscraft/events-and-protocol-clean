<?php

namespace App\Http\Livewire\User;

use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Livewire\Component;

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
    public $selected_role;

    public $roles;
    # public $group;

    public function mount($id)
    {
        $this->roles = Role::all();
        if (!auth()->user()->hasRole('Admin') && !auth()->user()->hasRole('EventsAdmin')) {
            # return redirect('dashboard');
        }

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
        $this->selected_role = $this->user->selected_role;

    }

    public function update()
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $validatedData = $this->validate([
            'last_name' => ['required', 'string', 'max:255'],
            'other_names' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'gender' => ['required', 'string', 'max:255'],
            'user_type' => ['required', 'string', 'max:255'],
            'address' => ['max:255'],
            'number' => ['max:255'],
            'city' => ['max:255'],
            'ZIP' => ['max:255'],
            'selected_role' => ['required'],
        ]);

        // No need to toggle the location property as it's handled directly in the Blade view

        $updateArray = [
            'last_name' => $validatedData['last_name'],
            'other_names' => $validatedData['other_names'],
            'email' => $validatedData['email'],
            'username' => $validatedData['username'],
            'gender' => $validatedData['gender'],
            'user_type' => $validatedData['user_type'],
            'address' => $validatedData['address'],
            'number' => $validatedData['number'],
            'city' => $validatedData['city'],
            'ZIP' => $validatedData['ZIP'],
            'selected_role' => $validatedData['selected_role'],
            'created_by' => auth()->user()->id,
            'updated_at' => Carbon::parse(date('Y-m-d h:i:s'))
        ];

        $findUser = User::where('username',$validatedData['username'])->first();
        if(!is_null($findUser)){
            unset($updateArray['username']);
        }

        $message = 'Failed to Update User';
        $alert_class = 'alert-danger';
//        $users = User::getAllUsers();

        if (User::where('id', $this->user->id)->update($updateArray)) {
            $message = 'User Updated Successfully';
            $alert_class = 'alert-success';
        }

        session()->flash('message', $message);
        session()->flash('alert-class', $alert_class);
//        return back()->with($users);
    }
    public function render(): View|Application|Factory|\Illuminate\Contracts\Foundation\Application
    {
        return view('livewire.user.edit');
    }
}
