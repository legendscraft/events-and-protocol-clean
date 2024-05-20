<?php

namespace Database\Seeders;

use App\Models\ApprovalLevel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Symfony\Component\Uid\Ulid;

class ApprovalLevelsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
        public function run()
    {
        // Define the initial approval levels
        $approvalLevels = [
            [
                'id'=>1,
                'ulid' => Ulid::generate(),
                'level' => 'Facilitator Approval',
                'active' => true,
            ],
            [
                'id'=>2,
                'ulid' => Ulid::generate(),
                'level' => 'Department Approval',
                'active' => true,
            ],
            [
                'id'=>3,
                'ulid' => Ulid::generate(),
                'level' => 'Protocol Office Approval',
                'active' => true,
            ],
            [
                'id'=>4,
                'ulid' => Ulid::generate(),
                'level' => 'Admin Approval',
                'active' => true,
            ],
            [
                'id'=>5,
                'ulid' => Ulid::generate(),
                'level' => 'Finance Approval',
                'active' => true,
            ],
            [
                'id'=>6,
                'ulid' => Ulid::generate(),
                'level' => 'Requester Approval',
                'active' => true,
            ],
        ];

        // Loop through the approval levels and insert them into the database
        foreach ($approvalLevels as $level) {
            ApprovalLevel::create($level);
        }
    }
}


