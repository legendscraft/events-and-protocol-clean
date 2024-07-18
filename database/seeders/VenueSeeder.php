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
        $venue_area1 = DB::table('venue_areas')->where('id', 1)->value('id');
        $venue_area2 = DB::table('venue_areas')->where('id', 8)->value('id');
        $venue_area3 = DB::table('venue_areas')->where('id', 4)->value('id');
        $venue_area4 = DB::table('venue_areas')->where('id', 6)->value('id');
        $venue_area5 = DB::table('venue_areas')->where('id', 5)->value('id');

        $data = [
            ['id' => 1, 'ulid' => Ulid::generate(), 'name' => 'GF-01', 'description' => 'Ground Floor Room 1', 'venue_area' => $venue_area1,'capacity' => 50, 'default_display_managed_venues' => false, 'is_a_cafeteria' => false, 'requires_approval' => true, 'requires_notification' => true, 'min_booking_hours' => 0 ,'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 2, 'ulid' => Ulid::generate(), 'name' => 'LT-05', 'description' => 'Lecture Theatre 5', 'venue_area' => $venue_area2,'capacity' => 100, 'default_display_managed_venues' => false, 'is_a_cafeteria' => false, 'requires_approval' => true, 'requires_notification' => true, 'min_booking_hours' => 48 , 'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 3, 'ulid' => Ulid::generate(), 'name' => 'TransCentury Auditorium', 'description' => 'SBS TransCentury Auditorium', 'venue_area' => $venue_area3,'capacity' => 150, 'default_display_managed_venues' => false, 'is_a_cafeteria' => false, 'requires_approval' => true, 'requires_notification' => true,  'min_booking_hours' => 24 ,'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 4, 'ulid' => Ulid::generate(), 'name' => 'Jasmine Boardroom', 'description' => 'The Panari Hotel Boardroom', 'venue_area' => $venue_area4,'capacity' => 20, 'default_display_managed_venues' => false, 'is_a_cafeteria' => false, 'requires_approval' => true, 'requires_notification' => true, 'min_booking_hours' => 24 , 'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 5, 'ulid' => Ulid::generate(), 'name' => 'Atrium', 'description' => 'SBS Atrium', 'venue_area' => $venue_area3,'capacity' => 40, 'default_display_managed_venues' => false, 'is_a_cafeteria' => false, 'requires_approval' => true, 'requires_notification' => true, 'min_booking_hours' => 0 , 'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 6, 'ulid' => Ulid::generate(), 'name' => 'Graduation Square', 'description' => 'SU Graduation Square', 'venue_area' => $venue_area5,'capacity' => 300, 'default_display_managed_venues' => false, 'is_a_cafeteria' => false, 'requires_approval' => true, 'requires_notification' => true, 'min_booking_hours' => 0 ,'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 7, 'ulid' => Ulid::generate(), 'name' => 'Lulu Boardroom', 'description' => 'Lulu Boardroom', 'venue_area' => $venue_area2,'capacity' => 15, 'default_display_managed_venues' => false, 'is_a_cafeteria' => false, 'requires_approval' => false, 'requires_notification' => false, 'min_booking_hours' => 0 , 'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            # Default display for SBS locally managed venue areas
            ['id' => 8, 'ulid' => Ulid::generate(), 'name' => 'SBS', 'description' => 'For SBS Events', 'venue_area' => $venue_area3, 'capacity' => 500, 'default_display_managed_venues' => true, 'is_a_cafeteria' => false, 'requires_approval' => false, 'requires_notification' => true, 'min_booking_hours' => 0 , 'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 9, 'ulid' => Ulid::generate(), 'name' => 'Maasai Mara', 'description' => 'Maasai Mara Cafeteria', 'venue_area' => $venue_area3, 'capacity' => 500, 'default_display_managed_venues' => false, 'is_a_cafeteria' => true, 'requires_approval' => false, 'requires_notification' => true, 'min_booking_hours' => 0 , 'active' => true, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
        ];
        DB::table('venues')->insert($data);
    }
}
