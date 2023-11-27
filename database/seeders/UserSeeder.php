<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $userRole = Role::where('name', 'Admin')->value('id');

        $user = new User;
        $user->last_name = 'Kasera';
        $user->other_names = 'Lawrence Mwakio';
        $user->gender = 'Male';
        $user->username = 'lkasera';
        $user->email = 'lkasera@strathmore.edu';
        $user->user_type = 1;
        $user->password = Hash::make('lkasera@strathmore.edu');
        $user->save();
        $user->attachRole($userRole);
    }
}
