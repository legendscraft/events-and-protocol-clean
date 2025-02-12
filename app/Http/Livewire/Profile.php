<?php

namespace App\Http\Livewire;

use App\Models\Department;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Profile extends Component
{
    public User $user;
    public $showSavedAlert = false;
    public $showDemoNotification = false;
    public $departmentID, $roleID;

    public function rules() {

        return [
            'user.other_names' => 'max:15',
            'user.last_name' => 'max:20',
            'user.email' => 'email',
            'user.username' => 'email',
            'user.gender' => ['required', Rule::in(['Male', 'Female', 'Other'])],
            'user.address' => 'max:40',
            'user.number' => 'numeric',
            'user.city' => 'max:20',
            'user.ZIP' => 'numeric',
        ];
    }

    public function mount() {
        $this->user = auth()->user();
        $this->departmentID = DB::table('user_department')->where('user_id', $this->user->id)->value('department_id');
        $this->roleID = DB::table('role_user')->where('user_id', $this->user->id)->value('role_id');
    }

    public function save()
    {
        if(env('IS_DEMO')) {
            $this->showDemoNotification = true;
        }
        else {
        $this->validate();

        $this->user->save();

        $this->showSavedAlert = true;
        }
    }

    public function render()
    {
        return view('livewire.profile');
    }
}
