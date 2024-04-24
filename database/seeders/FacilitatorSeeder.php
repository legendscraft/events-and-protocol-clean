<?php

namespace Database\Seeders;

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
        $data = [
            ['id'=>1,'ulid' => Ulid::generate(),'name' => 'Cafeteria','description' => 'Meal packages are provided by the cafeteria for the events held in University','active' => true,],
            ['id'=>2,'ulid' => Ulid::generate(),'name' => 'Security','description' => 'Parking Spaces are managed by the Security','active' => true,],
            ['id'=>3,'ulid' => Ulid::generate(),'name' => 'Admin','description' => 'Admin Services ','active' => true,],
        ];
        DB::table('facilitators')->insert($data);

    }
}
