<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Facilitator;
use Illuminate\Database\Seeder;
use Symfony\Component\Uid\Ulid;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FacilitatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $facilitatorDepartments = Department::where(['is_facilitator' => 1, 'active' => 1])->get();
        if(!empty($facilitatorDepartments)){
            foreach($facilitatorDepartments as $facilitatorDepartment){
                $data = array(
                    'ulid' => Ulid::generate(),
                    'department_id' => $facilitatorDepartment->id,
                    'name' => $facilitatorDepartment->dept_abbr,
                    'description' => $facilitatorDepartment->dept_name,
                    'active' => true,
                );
                Facilitator::create($data);
            }
        }
    }
}
