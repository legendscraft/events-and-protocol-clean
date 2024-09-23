<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\EventRequesterDepartment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Uid\Ulid;

class EventRequestersDepartmentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample data for seeding
        // Fetch all active users
        $users = User::where('active',1)->get();
        // Fetch 5 random departments
        # $departments = Department::where('active', 1)->inRandomOrder()->limit(5)->get();
        $departments = Department::where('active', 1)->get();
        // Get the id of ICTS department
        $ictsDepartment = Department::where(['active' => 1, 'dept_abbr' => 'ICTS'])->value('id');

        foreach($users as $user){
            foreach($departments as $department){
                # Insert the random departments
                if(!DB::table('event_requesters_departments')->where(['user_id' => $user->id, 'department_id' => $department->id])->exists()){
                    $insertArray = array(
                        'ulid' => Ulid::generate(),
                        'user_id' => $user->id,
                        'department_id' => $department->id,
                        'created_by' => $user->id,
                        'active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    );
                }
                DB::table('event_requesters_departments')->insert($insertArray);
            }

            # Insert the ICTS department if it doesn't exist
            if(!is_null($ictsDepartment) || !empty($ictsDepartment)){
                if(!DB::table('event_requesters_departments')->where(['user_id' => $user->id, 'department_id' => $ictsDepartment])->exists()){
                    DB::table('event_requesters_departments')->insert(
                        array(
                            'ulid' => Ulid::generate(),
                            'user_id' => $user->id,
                            'department_id' => $ictsDepartment,
                            'created_by' => $user->id,
                            'active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        )
                    );
                }
            }
        }
    }
}
