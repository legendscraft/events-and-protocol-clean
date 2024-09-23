<?php

namespace Database\Seeders;

use App\Models\ApprovalLevel;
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
        $approvalLevels = ApprovalLevel::all();

        if(!empty($approvalLevels)){
            foreach($approvalLevels as $approvalLevel){
                $statuses = [
                    [
                        'ulid' => Ulid::generate(),
                        'status' => 'Decline',
                        'approval_level_id' => $approvalLevel->id,
                        'is_green_light' => false,
                        'implies_skip_level' => false,
                        'implies_revise_action' => false,
                        'implies_rejection' => true,
                        'active' => true,
                    ],
                    [
                        'ulid' => Ulid::generate(),
                        'status' => 'Approve',
                        'approval_level_id' => $approvalLevel->id,
                        'is_green_light' => true,
                        'implies_skip_level' => false,
                        'implies_revise_action' => false,
                        'implies_rejection' => false,
                        'active' => true,
                    ],
                    [
                        'ulid' => Ulid::generate(),
                        'status' => 'Skip',
                        'approval_level_id' => $approvalLevel->id,
                        'is_green_light' => false,
                        'implies_skip_level' => true,
                        'implies_revise_action' => false,
                        'implies_rejection' => false,
                        'active' => true,
                    ],
                    [
                        'ulid' => Ulid::generate(),
                        'status' => 'Revise',
                        'approval_level_id' => $approvalLevel->id,
                        'is_green_light' => false,
                        'implies_skip_level' => false,
                        'implies_revise_action' => true,
                        'implies_rejection' => false,
                        'active' => true,
                    ],
                ];
                foreach ($statuses as $status) {
                    ApprovalLevelStatus::create($status);
                }
            }
        }
    }
}
