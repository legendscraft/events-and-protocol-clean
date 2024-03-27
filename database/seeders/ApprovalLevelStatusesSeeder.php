<?php

namespace Database\Seeders;

use App\Models\ApprovalLevelStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Symfony\Component\Uid\Ulid;

class ApprovalLevelStatusesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            [
                'id'=>1,
                'ulid' => (new Ulid())->toRfc4122(),
                'status' => 'Decline',
                'approval_level_id' => 1,
                'active' => true,
            ],
            [
                'id'=>2,
                'ulid' => (new Ulid())->toRfc4122(),
                'status' => 'Approve',
                'approval_level_id' => 1,
                'active' => true,
            ],
        ];

        // Loop through the statuses and insert them into the database
        foreach ($statuses as $status) {
            ApprovalLevelStatus::create($status);
        }
    }
}
