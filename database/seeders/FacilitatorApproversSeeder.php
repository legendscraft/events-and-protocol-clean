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
        $facilitators = Facilitator::where( 'active', 1)->get();
        $approver = User::where(['username' => 'lkasera', 'active' => 1])->value('id');
        if(!empty($facilitators)){
            foreach($facilitators as $facilitator){
                $data = array(
                    'facilitator_id' => $facilitator->id,
                    'approver_id' => $approver,
                    'active' => true,
                    "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                    "updated_at" => Carbon::parse(date('Y-m-d H:i:s')),
                );
                FacilitatorApproval::create($data);
            }
        }
    }
}
