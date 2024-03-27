<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Uid\Ulid;

class VenueAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $venue_type1 = DB::table('venue_types')->where('name', 'Internal')->value('id');
        $venue_type2 = DB::table('venue_types')->where('name', 'External')->value('id');

        $data = [
            ['id' => 1, 'ulid' => Ulid::generate(), 'name' => 'STMB', 'description' => 'Sir Thomas Moore Building','venue_type' => $venue_type1, 'active'=> true,'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 2, 'ulid' => Ulid::generate(), 'name' => 'Main Auditorium', 'description' => 'Main Auditorium','venue_type' => $venue_type1, 'active'=> true,'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 3, 'ulid' => Ulid::generate(), 'name' => 'MSB', 'description' => 'Mathematics Science Building','venue_type' => $venue_type1, 'active'=> true,'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 4, 'ulid' => Ulid::generate(), 'name' => 'SBS ', 'description' => 'SBS Building','venue_type' => $venue_type1, 'active'=> true,'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 5, 'ulid' => Ulid::generate(), 'name' => 'The Panari Hotel', 'description' => 'The Panari Hotel','venue_type' => $venue_type2, 'active'=> true,'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 6, 'ulid' => Ulid::generate(), 'name' => 'Sample Building', 'description' => 'Sample Building','venue_type' => $venue_type1, 'active'=> true,'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 7, 'ulid' => Ulid::generate(), 'name' => 'Sample Building1', 'description' => 'Sample Building 1','venue_type' => $venue_type2, 'active'=> true,'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
        ];
        DB::table('venue_areas')->insert($data);

    }
}
