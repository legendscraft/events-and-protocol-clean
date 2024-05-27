<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class VenueChargeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $venueCharges = [
            [
                'venue_id' => 1,
                'event_type_id' => 1,
                'charges_type' => null, // Meant to capture whether the charge is per capacity or per venue
                'charges' => 10000.00,
                'charge_per_capacity' => 10000,
                'active' => 1,
                'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'venue_id' => 1,
                'event_type_id' => 2,
                'charges_type' => null,
                'charges' => 5000.00,
                'charge_per_capacity' => 5000,
                'active' => 1,
                'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'venue_id' => 2,
                'event_type_id' => 1,
                'charges_type' => null,
                'charges' => 20000.00,
                'charge_per_capacity' => 50000,
                'active' => 1,
                'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'venue_id' => 2,
                'event_type_id' => 2,
                'charges_type' => null,
                'charges' => 10000.00,
                'charge_per_capacity' => 30000,
                'active' => 1,
                'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'venue_id' => 7,
                'event_type_id' => 1,
                'charges_type' => null,
                'charges' => 0.00,
                'charge_per_capacity' => 0,
                'active' => 1,
                'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'venue_id' => 7,
                'event_type_id' => 2,
                'charges_type' => null,
                'charges' => 0.00,
                'charge_per_capacity' => 0,
                'active' => 1,
                'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'venue_id' => 3,
                'event_type_id' => 1,
                'charges_type' => null,
                'charges' => 80000.00,
                'charge_per_capacity' => 80000,
                'active' => 1,
                'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'venue_id' => 3,
                'event_type_id' => 2,
                'charges_type' => null,
                'charges' => 40000.00,
                'charge_per_capacity' => 40000,
                'active' => 1,
                'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'venue_id' => 4,
                'event_type_id' => 1,
                'charges_type' => null,
                'charges' => 45000.00,
                'charge_per_capacity' => 45000,
                'active' => 1,
                'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'venue_id' => 4,
                'event_type_id' => 2,
                'charges_type' => null,
                'charges' => 25000.00,
                'charge_per_capacity' => 25000,
                'active' => 1,
                'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'venue_id' => 6,
                'event_type_id' => 1,
                'charges_type' => null,
                'charges' => 200000.00,
                'charge_per_capacity' => 200000,
                'active' => 1,
                'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
            ],
            [
                'venue_id' => 6,
                'event_type_id' => 2,
                'charges_type' => null,
                'charges' => 150000.00,
                'charge_per_capacity' => 150000,
                'active' => 1,
                'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
            ],
        ];

        // Insert data into the table
        DB::table('venue_charges')->insert($venueCharges);
    }
}
