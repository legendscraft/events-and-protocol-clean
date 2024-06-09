<?php

namespace Database\Seeders;

use App\Models\Department;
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

        $userNames = array(
            1 => 'lkasera',
            2 => 'joachieng',
            3 => 'ggahir',
            4 => 'smaosa',
            5 => 'mndeto',
            6 => 'smomanyi',
            7 => 'akinanu',
        );

        $arrContextOptions = array(
            "ssl" => array(
                "verify_peer" => false,
                "verify_peer_name" => false,
            ),
        );

        foreach($userNames as $userName){

            $user_details_web_service = file_get_contents(env('STAFF_DATASERVICE_URL') . $userName, false, stream_context_create($arrContextOptions));

            if(!empty($user_details_web_service)){
                $staff_details = json_decode($user_details_web_service);

                # Create a New Staff User
                $user = new User;
                $user->last_name = $staff_details->lastName;
                $user->other_names = $staff_details->firstName . ' ' . $staff_details->middleName;
                $user->gender = $staff_details->gender;
                $user->username = $staff_details->username;
                $user->email = $staff_details->email;
                $user->user_type = 1;
                $user->password = Hash::make($staff_details->email);;
                $user->save();
                $user->attachRole($userRole);

                # Insert User Department
                $departmentShortName = Department::where(['dept_abbr' => $staff_details->departmentShortName, 'active' => 1])->first();
                $userDepartment = array(
                    'user_id' => $user->id,
                    'department_id' => $departmentShortName->id
                );
                DB::table('user_department')->insert($userDepartment);
            }
        }
    }
}
