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
                'ulid' => Ulid::generate(),
                'name' => 'Sangale',
                'description' => 'Sangale Campus',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ulid' => Ulid::generate(),
                'name' => 'SBS',
                'description' => 'Strathmore Business School',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ulid' => Ulid::generate(),
                'name' => 'Out of Campus',
                'description' => 'Venues not within Strathmore University',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ulid' => Ulid::generate(),
                'name' => 'Keri',
                'description' => 'Keri Campus',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('campuses')->insert($campuses);
    }
}
