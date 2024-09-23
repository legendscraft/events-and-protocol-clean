<?php

namespace Database\Seeders;

use App\Models\ApprovalLevel;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Uid\Ulid;

class ApprovalLevelsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
        public function run()
    {
        Schema::disableForeignKeyConstraints();

        DB::table('approval_levels')->truncate();
        // Define the initial approval levels
        $approvalLevels = [
            [
                'ulid' => Ulid::generate(),
                'level' => 'Facilitator Approval',
                'slug' => 'facilitator-approval',
                'position' => 1,
                'active' => true,
                'is_facilitator_approver' => true,
                'is_requester_confirmation' => false,
                'is_admin_approver' => false,
                'can_upload_files' => true,
                "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'ulid' => Ulid::generate(),
                'level' => 'Department Approval',
                'slug' => 'department-approval',
                'position' => 2,
                'active' => true,
                'is_facilitator_approver' => false,
                'is_requester_confirmation' => false,
                'is_admin_approver' => false,
                'can_upload_files' => true,
                "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'ulid' => Ulid::generate(),
                'level' => 'Protocol Office Approval',
                'slug' => 'protocol-office-approval',
                'position' => 4,
                'active' => true,
                'is_facilitator_approver' => false,
                'is_requester_confirmation' => false,
                'is_admin_approver' => false,
                'can_upload_files' => true,
                "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'ulid' => Ulid::generate(),
                'level' => 'Admin Approval',
                'slug' => 'admin-approval',
                'position' => 3,
                'active' => true,
                'is_facilitator_approver' => false,
                'is_requester_confirmation' => false,
                'is_admin_approver' => true,
                'can_upload_files' => true,
                "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'ulid' => Ulid::generate(),
                'level' => 'Finance Approval',
                'slug' => 'finance-approval',
                'position' => 6,
                'active' => true,
                'is_facilitator_approver' => false,
                'is_requester_confirmation' => false,
                'is_admin_approver' => false,
                'can_upload_files' => true,
                "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'ulid' => Ulid::generate(),
                'level' => 'Procurement Approval',
                'slug' => 'procurement-approval',
                'position' => 5,
                'active' => true,
                'is_facilitator_approver' => false,
                'is_requester_confirmation' => false,
                'is_admin_approver' => false,
                'can_upload_files' => true,
                "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'ulid' => Ulid::generate(),
                'level' => 'Requester Approval',
                'slug' => 'requester-approval',
                'position' => 7,
                'active' => true,
                'is_facilitator_approver' => false,
                'is_requester_confirmation' => true,
                'is_admin_approver' => false,
                'can_upload_files' => true,
                "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
            ],
        ];

        ApprovalLevel::insert($approvalLevels);

        Schema::enableForeignKeyConstraints();
        // Loop through the approval levels and insert them into the database
        /*foreach ($approvalLevels as $level) {
            ApprovalLevel::create($level);
        }*/
    }
}


