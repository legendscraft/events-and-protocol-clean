<?php

namespace Database\Seeders;

use App\Models\Department;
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
    }
}
