<?php

namespace Database\Seeders;

use App\Models\ApprovalLevel;
use Carbon\Carbon;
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
                'position' => 3,
                'active' => true,
                'is_facilitator_approver' => true,
                'can_upload_files' => true,
                "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'id'=>2,
                'ulid' => Ulid::generate(),
                'level' => 'Department Approval',
                'position' => 1,
                'active' => true,
                'is_facilitator_approver' => false,
                'can_upload_files' => true,
                "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'id'=>3,
                'ulid' => Ulid::generate(),
                'level' => 'Protocol Office Approval',
                'position' => 4,
                'active' => true,
                'is_facilitator_approver' => false,
                'can_upload_files' => true,
                "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'id'=>4,
                'ulid' => Ulid::generate(),
                'level' => 'Admin Approval',
                'position' => 2,
                'active' => true,
                'is_facilitator_approver' => false,
                'can_upload_files' => true,
                "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'id'=>5,
                'ulid' => Ulid::generate(),
                'level' => 'Finance Approval',
                'position' => 6,
                'active' => true,
                'is_facilitator_approver' => false,
                'can_upload_files' => true,
                "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'id'=>6,
                'ulid' => Ulid::generate(),
                'level' => 'Procurement Approval',
                'position' => 5,
                'active' => true,
                'is_facilitator_approver' => false,
                'can_upload_files' => true,
                "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'id'=>7,
                'ulid' => Ulid::generate(),
                'level' => 'Requester Approval',
                'position' => 7,
                'active' => true,
                'is_facilitator_approver' => false,
                'can_upload_files' => true,
                "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
            ],
        ];

        ApprovalLevel::insert($approvalLevels);
        // Loop through the approval levels and insert them into the database
        /*foreach ($approvalLevels as $level) {
            ApprovalLevel::create($level);
        }*/
    }
}


