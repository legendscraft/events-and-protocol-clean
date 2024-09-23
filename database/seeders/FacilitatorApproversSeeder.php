<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Facilitator;
use App\Models\FacilitatorApproval;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Symfony\Component\Uid\Ulid;

class FacilitatorApproversSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('active', 1)->get();

        if($users->count() > 0){
            $facilitators = Facilitator::where('active', 1)->get();

            foreach($users as $user){
                if($facilitators->count() > 0){
                    foreach($facilitators as $facilitator){
                        $data = array(
                            'facilitator_id' => $facilitator->id,
                            'approver_id' => $user->id,
                            'active' => true,
                            "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                            "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
                        );
                        FacilitatorApproval::create($data);
                    }
                }
            }

        }
    }
}
