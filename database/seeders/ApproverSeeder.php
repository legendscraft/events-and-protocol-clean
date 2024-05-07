<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Symfony\Component\Uid\Ulid;
use Illuminate\Support\Facades\DB;
use App\Models\User; // Assuming your User model is in the App\Models namespace
use App\Models\ApprovalLevel; // Assuming your ApprovalLevel model is in the App\Models namespace

class ApproverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Retrieve the IDs of approval levels
        $approver1 = ApprovalLevel::where('level', 'Level 1')->value('id');
        $approver2 = ApprovalLevel::where('level', 'Level 2')->value('id');

        // Retrieve the ID of the user
        $user = User::first(); // Retrieve the first user, you might adjust this according to your user retrieval logic

        // Define the data to be seeded
        $data = [
            [
                'ulid' => Ulid::generate(),
                'approval_level_id' => $approver1,
                'user_id' => $user->id, // Set the user_id directly from the user object
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ulid' => Ulid::generate(),
                'approval_level_id' => $approver2,
                'user_id' => $user->id, // Set the user_id directly from the user object
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Add more data as needed
        ];

        // Insert the data into the database
        DB::table('approvers')->insert($data);
    }
}
