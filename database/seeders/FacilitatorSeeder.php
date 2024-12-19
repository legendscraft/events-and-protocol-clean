<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Facilitator;
use Illuminate\Database\Seeder;
use Symfony\Component\Uid\Ulid;

class FacilitatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define email mappings based on department abbreviations
        $emailMappings = [
            'ADMIN' => 'adminteam@strathmore.edu',
            'AER' => 'alumni@strathmore.edu',
            'SC' => 'cafeteriaservices@strathmore.edu',
            'HOUSEKEEPING' => 'housekeeping@strathmore.edu',
            'ICTS' => 'support@strathmore.edu',
            'SECURITY' => 'susecurity@strathmore.edu',
            'STH-CAFE' => 'patecafeteria@strathmore.edu',
            'UR' => 'communications@strathmore.edu',
        ];

        // Fetch active facilitator departments
        $facilitatorDepartments = Department::where(['is_facilitator' => 1, 'active' => 1])->get();

        if ($facilitatorDepartments->isNotEmpty()) {
            foreach ($facilitatorDepartments as $facilitatorDepartment) {
                // Determine the email based on department abbreviation
                $email = $emailMappings[$facilitatorDepartment->dept_abbr] ?? null;

                $data = [
                    'ulid' => Ulid::generate(),
                    'department_id' => $facilitatorDepartment->id,
                    'name' => $facilitatorDepartment->dept_abbr,
                    'description' => $facilitatorDepartment->dept_name,
                    'email' => $email,
                    'active' => true,
                ];

                Facilitator::create($data);
            }
        }
    }
}
