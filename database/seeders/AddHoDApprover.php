<?php

namespace Database\Seeders;

use App\Models\ApprovalLevel;
use App\Models\Approver;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AddHoDApprover extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Initialize the file get contents context options
        $arrContextOptions = array(
            "ssl" => array(
                "verify_peer" => false,
                "verify_peer_name" => false,
            ),
        );

        // Get the role that is assigned to the Head of Department
        $hodRole = Role::where('name', 'HoD')->value('id');

        // For this to work, the 'slug' value must be 'department-approval' in the 'approval_levels' table
        $hodApprovalLevel = ApprovalLevel::where(['slug' => 'department-approval', 'active' => 1])->value('id');

        // Where the user is 'Staff' and is 'Active'
        $users = User::where(['users.user_type' => 1, 'users.active' => 1, 'departments.active' => 1])
            ->join('user_department' , 'users.id', '=', 'user_department.user_id')
            ->join('departments' , 'user_department.department_id', '=', 'departments.id')
            ->select(array(
                'users.id',
                'users.username',
                'departments.id as dept_id',
                'departments.dept_abbr',
            ))->get();

        foreach($users as $user){

            // Check if the user department has a HoD approver (i.e. an approver at the department level)
            $doesUserDepartmentHaveHoDApprover = Approver::where(['department_id' => $user->dept_id, 'approval_level_id' => $hodApprovalLevel])->exists();

            // If the department does not have a HoD approver
            if(!$doesUserDepartmentHaveHoDApprover){

                // Fetch the user details from the staff data service - the point is to get the HoD username
                $user_details_web_service = file_get_contents(env('STAFF_DATASERVICE_URL') . $user->username, false, stream_context_create($arrContextOptions));

                // If the user details are not empty
                if(!empty($user_details_web_service)) {
                    $staff_details = json_decode($user_details_web_service);

                    // Begin Create the HoD account -------------------------------------------------------
                    // From the Staff details, get the HoD username and check if the HoD user exists (If the HoD user does not exist, create the HoD user)
                    if(User::where('username', $staff_details->hodUsername)->doesntExist()){

                        $hod_user_details_web_service = file_get_contents(env('STAFF_DATASERVICE_URL') . $staff_details->hodUsername, false, stream_context_create($arrContextOptions));

                        # Create a New Staff HoD User
                        if(!empty($hod_user_details_web_service)){
                            $hod_staff_details = json_decode($hod_user_details_web_service);

                            # Create a New HoDStaff User
                            $hod_user = new User;
                            $hod_user->last_name = $hod_staff_details->lastName;
                            $hod_user->other_names = $hod_staff_details->firstName . ' ' . $hod_staff_details->middleName;
                            $hod_user->gender = $hod_staff_details->gender;
                            $hod_user->username = $hod_staff_details->username;
                            $hod_user->email = $hod_staff_details->email;
                            $hod_user->user_type = 1;
                            $hod_user->password = Hash::make($hod_staff_details->email);;
                            $hod_user->save();
                            $hod_user->attachRole($hodRole);

                            # Insert HoD User Department
                            $departmentShortName = Department::where(['dept_abbr' => $hod_staff_details->departmentShortName, 'active' => 1])->first();
                            $userDepartment = array(
                                'user_id' => $hod_user->id,
                                'department_id' => $departmentShortName->id
                            );
                            DB::table('user_department')->insert($userDepartment);
                        }

                    }
                    else{ // Else attach the HoD role to the HoD user
                        $HoDUser = User::where('username', $staff_details->hodUsername)->first();

                        if ($HoDUser) {
                            if(DB::table('role_user')->where(['role_id' => $hodRole, 'user_id' => $HoDUser->id])->doesntExist()){
                                $HoDUser->attachRole($hodRole);
                            }
                        }
                    }
                    // End Create the HoD account ---------------------------------------------------------
                }
            }
        }
    }
}
