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
            ['id' => 1, 'ulid' => Ulid::generate(), 'name' => 'STMB', 'description' => 'Sir Thomas Moore Building','venue_type' => $venue_type1,'campus' =>4, 'active' => true, 'managed_locally' => false, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 2, 'ulid' => Ulid::generate(), 'name' => 'STC', 'description' => 'Students Center','venue_type' => $venue_type1,'campus' =>4, 'active' => true, 'managed_locally' => false, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 3, 'ulid' => Ulid::generate(), 'name' => 'MSB', 'description' => 'Mathematics Science Building','venue_type' => $venue_type1,'campus' =>4, 'active' => true, 'managed_locally' => false, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 4, 'ulid' => Ulid::generate(), 'name' => 'SBS ', 'description' => 'Strathmore Business School','venue_type' => $venue_type1,'campus' =>2, 'active' => true, 'managed_locally' => true,'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 5, 'ulid' => Ulid::generate(), 'name' => 'Grounds ', 'description' => 'Open Venues Within Strathmore University','venue_type' => $venue_type1,'campus' =>4, 'active'=> true, 'managed_locally' => false, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 6, 'ulid' => Ulid::generate(), 'name' => 'The Panari Hotel', 'description' => 'The Panari Hotel','venue_type' => $venue_type2,'campus' =>3, 'active' => true, 'managed_locally' => false, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 7, 'ulid' => Ulid::generate(), 'name' => 'Radisson Blu', 'description' => 'Radisson Blu Hotels & Resorts','venue_type' => $venue_type2,'campus' =>3, 'active' => true, 'managed_locally' => false, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 8, 'ulid' => Ulid::generate(), 'name' => 'Central Building', 'description' => 'Phase 1: Central Building','venue_type' => $venue_type1,'campus' =>1, 'active' => true, 'managed_locally' => false, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
        ];
        DB::table('venue_areas')->insert($data);

    }
}
