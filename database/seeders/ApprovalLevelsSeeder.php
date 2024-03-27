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
                'ulid' => (new Ulid())->toRfc4122(),
                'level' => 'Level 1',
                'active' => true,
            ],
            [
                'id'=>2,
                'ulid' => (new Ulid())->toRfc4122(),
                'level' => 'Level 2',
                'active' => true,
            ],
            [
                'id'=>3,
                'ulid' => (new Ulid())->toRfc4122(),
                'level' => 'Level 3',
                'active' => true,
            ],
            [
                'id'=>4,
                'ulid' => (new Ulid())->toRfc4122(),
                'level' => 'Level 4',
                'active' => true,
            ],
            [
                'id'=>5,
                'ulid' => (new Ulid())->toRfc4122(),
                'level' => 'Level 5',
                'active' => true,
            ],
            [
                'id'=>6,
                'ulid' => (new Ulid())->toRfc4122(),
                'level' => 'Level 6',
                'active' => true,
            ],
        ];

        // Loop through the approval levels and insert them into the database
        foreach ($approvalLevels as $level) {
            ApprovalLevel::create($level);
        }
    }
}


