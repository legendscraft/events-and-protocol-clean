<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Uid\Ulid;

class VenueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $venue_area1 = DB::table('venue_areas')->where('name', 'STMB')->value('id');
        $venue_area2 = DB::table('venue_areas')->where('name', 'Main Auditorium')->value('id');
        $venue_area3 = DB::table('venue_areas')->where('name', 'MSB')->value('id');
        $venue_area4 = DB::table('venue_areas')->where('name', 'SBS')->value('id');
        $venue_area5 = DB::table('venue_areas')->where('name', 'The Panari Hotel')->value('id');
        $venue_area6 = DB::table('venue_areas')->where('name', 'Sample Building')->value('id');
        $venue_area7 = DB::table('venue_areas')->where('name', 'Sample BUilding1')->value('id');

        $data = [
            ['id' => 1, 'ulid' => Ulid::generate(), 'name' => 'Microsoft Auditorium', 'description' => 'Microsoft Auditorium', 'venue_area' => $venue_area1,'capacity' => 180, 'requires_approval' => true, 'min_booking_hours' => 0 ,'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 2, 'ulid' => Ulid::generate(), 'name' => 'Main Auditorium', 'description' => 'Main Auditorium', 'venue_area' => $venue_area2,'capacity' => 200, 'requires_approval' => true, 'min_booking_hours' => 48 , 'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 3, 'ulid' => Ulid::generate(), 'name' => 'MSB1', 'description' => 'MSB1', 'venue_area' => $venue_area3,'capacity' => 100, 'requires_approval' => true,  'min_booking_hours' => 24 ,'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 4, 'ulid' => Ulid::generate(), 'name' => 'SBS TransCentury Auditorium', 'description' => 'SBS TransCentury Auditorium', 'venue_area' => $venue_area4,'capacity' => 120, 'requires_approval' => true, 'min_booking_hours' => 0 , 'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 5, 'ulid' => Ulid::generate(), 'name' => 'Atrium', 'description' => 'Atrium', 'venue_area' => $venue_area4,'capacity' => 40, 'requires_approval' => true, 'min_booking_hours' => 0 , 'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 6, 'ulid' => Ulid::generate(), 'name' => 'Panari Hotel Auditorium', 'description' => 'Panari Hotel Auditorium', 'venue_area' => $venue_area5,'capacity' => 300, 'requires_approval' => true, 'min_booking_hours' => 0 ,'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 7, 'ulid' => Ulid::generate(), 'name' => 'Sample Building Auditorium', 'description' => 'Sample Building Auditorium', 'venue_area' => $venue_area6,'capacity' => 250, 'requires_approval' => true,'min_booking_hours' => 0 , 'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 8, 'ulid' => Ulid::generate(), 'name' => 'Sample Building 1 Auditorium', 'description' => 'Sample Building 1 Auditorium', 'venue_area' => $venue_area7,'capacity' => 200, 'requires_approval' => true, 'min_booking_hours' => 0 ,'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
        ];
        DB::table('venues')->insert($data);

    }
}
