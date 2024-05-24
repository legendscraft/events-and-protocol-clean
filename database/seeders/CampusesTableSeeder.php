<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Symfony\Component\Uid\Ulid;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CampusesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $campuses = [
            [
                'id'=>1,
                'ulid' => Ulid::generate(),
                'name' => 'SU',
                'description' => 'Strathmore University',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id'=>2,
                'ulid' => Ulid::generate(),
                'name' => 'SBS',
                'description' => 'Strathmore Business School',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id'=>3,
                'ulid' => Ulid::generate(),
                'name' => 'No-Campus',
                'description' => 'Venues not within Strathmore University',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('campuses')->insert($campuses);
    }
}
