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
                    'name' => $facilitatorDepartment->dept_abbr,
                    'description' => $facilitatorDepartment->dept_name,
                    'active' => true,
                );
                Facilitator::create($data);
            }
        }
        /*$data = [
            ['id'=>1,'ulid' => Ulid::generate(),'name' => 'Cafeteria','description' => 'The Cafeteria Services: For Events Held Within the University','active' => true,],
            ['id'=>2,'ulid' => Ulid::generate(),'name' => 'Security','description' => 'The University Security Services','active' => true,],
            ['id'=>3,'ulid' => Ulid::generate(),'name' => 'Admin','description' => 'The University Admin Services','active' => true,],
            ['id'=>4,'ulid' => Ulid::generate(),'name' => 'Housekeeping','description' => 'The University Housekeeping Services','active' => true,],
        ];
        DB::table('facilitators')->insert($data);*/
    }
}
