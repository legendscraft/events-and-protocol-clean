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
        $sangale_campus_id = DB::table('campuses')->where('id', 1)->value('id');
        $sbs_campus_id = DB::table('campuses')->where('id', 2)->value('id');
        $no_campus_id = DB::table('campuses')->where('id', 3)->value('id');
        $keri_campus_id = DB::table('campuses')->where('id', 4)->value('id');

        $venueTypes = [
            [
                'ulid' => Ulid::generate(),
                'name' => 'Internal',
                'description' => 'Internal venue type',
                'active' => true,
                'campus' => $sangale_campus_id
            ],
            [
                'ulid' => Ulid::generate(),
                'name' => 'Internal',
                'description' => 'Internal venue type',
                'active' => true,
                'campus' => $sbs_campus_id
            ],
            [
                'ulid' => Ulid::generate(),
                'name' => 'Internal',
                'description' => 'Internal venue type',
                'active' => true,
                'campus' => $keri_campus_id
            ],
            [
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
