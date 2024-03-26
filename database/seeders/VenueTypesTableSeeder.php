<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Symfony\Component\Uid\Ulid;

class VenueTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $su_campus_id = DB::table('campuses')->where('name', 'SU')->value('id');
        $sbs_campus_id = DB::table('campuses')->where('name', 'SBS')->value('id');
        $no_campus_id = DB::table('campuses')->where('name', 'No-Campus')->value('id');

        $venueTypes = [
            [
                'id'=>1,
                'ulid' => Ulid::generate(),
                'name' => 'Internal',
                'description' => 'Internal venue type',
                'active' => true,
                'campus' => $su_campus_id 
            ],
            [
                'id'=>2,
                'ulid' => Ulid::generate(),
                'name' => 'Internal',
                'description' => 'Internal venue type',
                'active' => true,
                'campus' => $sbs_campus_id 
            ],
            [   
                'id'=>3,
                'ulid' => Ulid::generate(),
                'name' => 'External',
                'description' => 'External venue type',
                'active' => true,
                'campus' => $no_campus_id 
            ],
        ];

        DB::table('venue_types')->insert($venueTypes);

    }
}
