<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wurl = env('DS_DEPARTMENTS_API_BASEURL');
        $arrContextOptions=array(
            "ssl"=>array(
                "verify_peer"=>false,
                "verify_peer_name"=>false,
            ),
        );
        $allDepartments = file_get_contents($wurl, false, stream_context_create($arrContextOptions));
        $departmentDetails = json_decode($allDepartments);

        foreach ($departmentDetails as $departmentDetail){
            if (!DB::table('departments')->where('dept_abbr', '=', $departmentDetail->shortName)->exists()){
                # This section selects a few departments for inclusion as facilitators
                # SC - Cafeteria (SU)
                # ADMIN - Administration Services Department (SU)
                # ICTS - Information and Communication Technology Services
                # SECURITY - Security & Safety Department (SU)
                # HOUSEKEEPING - Housekeeping (SU)
                # UR - University Relations and Communications (SU)
                # CLINIC - Health Services (SU)
                # STH-CAFE - Pate Cafeteria (SU)
                $isFacilitator = 0;
                if(
                        $departmentDetail->shortName == 'SC' ||
                        $departmentDetail->shortName == 'ADMIN' ||
                        $departmentDetail->shortName == 'SECURITY' ||
                        $departmentDetail->shortName == 'HOUSEKEEPING' ||
                        $departmentDetail->shortName == 'ICTS'||
                        $departmentDetail->shortName == 'UR' ||
                        $departmentDetail->shortName == 'CLINIC'||
                        $departmentDetail->shortName == 'AER'||
                        $departmentDetail->shortName == 'STH-CAFE'
                ){
                    $isFacilitator = 1;
                }

                DB::table('departments')->insert([
                    "dept_abbr" => $departmentDetail->shortName,
                    "dept_name" => $departmentDetail->name,
                    "is_facilitator" => $isFacilitator,
                    "created_at" => Carbon::parse(date('Y-m-d H:i:s')),
                    "updated_at" => Carbon::parse(date('Y-m-d H:i:s'))
                ]);
            }else{
                echo ' This Record '.$departmentDetail->shortName.' Exists ';
            }
        }
    }
}
