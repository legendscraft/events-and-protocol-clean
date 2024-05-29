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
        //Fetch all user values from users table
        $users = User::pluck('id')->toArray();
        //Fetch all user values from departments table
        $departments = Department::pluck('id')->toArray();

        // Number of records
        $numberOfRecords = 10;

        // Seed the  table
        for ($i = 0; $i < $numberOfRecords; $i++) {
            // Select a random user ID as the creator of the record
            $createdBy = $users[array_rand($users)];
            DB::table('event_requesters_departments')->insert([
                'ulid' => Ulid::generate(),
                //Assign a random user ID as the requester
                'user_id' => $users[array_rand($users)],
                //Assign a random departments ID as the department
                'department_id' => $departments[array_rand($departments)],
                'created_by' => $createdBy,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        # Check if the ICTS department was inserted
        $ictsDepartment = Department::where(['active' => 1, 'dept_abbr' => 'ICTS'])->value('id');
        if($ictsDepartment > 0){
            $isICTSPartOfDepartments = EventRequesterDepartment::where('department_id', $ictsDepartment)->value('department_id');
            if($isICTSPartOfDepartments < 1){

                $ictsUser = User::where('id', 1)->value('id');
                DB::table('event_requesters_departments')->insert([
                    'ulid' => Ulid::generate(),
                    'user_id' => $ictsUser,
                    'department_id' => $ictsDepartment,
                    'created_by' => $ictsUser,
                    'active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

    }
}
