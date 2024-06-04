<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Symfony\Component\Uid\Ulid;
use Illuminate\Support\Facades\DB;
use App\Models\User; // Assuming your User model is in the App\Models namespace
use App\Models\ApprovalLevel; // Assuming your ApprovalLevel model is in the App\Models namespace
use App\Models\Department;

class ApproverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Retrieve the ID of the user
        # $user = User::first(); // Retrieve the first user, you might adjust this according to your user retrieval logic
        $users = User::where('active', 1)->get();

        if($users->count() > 0){
            $approvalLevels = ApprovalLevel::where('active', 1)->get();

            foreach($users as $user){
                $userDepartment = DB::table('user_department')->where('user_id', $user->id)->value('department_id');

                if($approvalLevels->count() > 0){
                    foreach($approvalLevels as $approvalLevel){
                        $data = [
                            'ulid' => Ulid::generate(),
                            'approval_level_id' => $approvalLevel->id,
                            'user_id' => $user->id, // Set the user_id directly from the user object
                            'department_id' => $userDepartment, // The user can approve events from their department at any level
                            'active' => 1,
                            'can_approve_own_requests' => 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                        DB::table('approvers')->insert($data);
                    }
                }
            }
        }
    }
}
