<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VenueChargeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $venueCharges = [
            // SBS TransCentury Auditorium
            ['venue_id' => 3, 'event_type_id' => 1, 'event_owner_id' => 1, 'charges_type' => 2, 'charges' => 30000, 'charge_per_capacity' => 120, 'active' => 1],
            ['venue_id' => 3, 'event_type_id' => 1, 'event_owner_id' => 1, 'charges_type' => 1, 'charges' => 50000, 'charge_per_capacity' => 120, 'active' => 1],
            ['venue_id' => 3, 'event_type_id' => 2, 'event_owner_id' => 2, 'charges_type' => 1, 'charges' => 200000, 'charge_per_capacity' => 120, 'active' => 1],
            ['venue_id' => 3, 'event_type_id' => 2, 'event_owner_id' => 2, 'charges_type' => 2, 'charges' => 200000, 'charge_per_capacity' => 120, 'active' => 1],

            // Main Auditorium
            ['venue_id' => 26, 'event_type_id' => 1, 'event_owner_id' => 1, 'charges_type' => 2, 'charges' => 30000, 'charge_per_capacity' => 450, 'active' => 1],
            ['venue_id' => 26, 'event_type_id' => 1, 'event_owner_id' => 1, 'charges_type' => 1, 'charges' => 50000, 'charge_per_capacity' => 450, 'active' => 1],
            ['venue_id' => 26, 'event_type_id' => 2, 'event_owner_id' => 2, 'charges_type' => 1, 'charges' => 120000, 'charge_per_capacity' => 450, 'active' => 1],
            ['venue_id' => 26, 'event_type_id' => 2, 'event_owner_id' => 2, 'charges_type' => 2, 'charges' => 200000, 'charge_per_capacity' => 450, 'active' => 1],

            // Microsoft Auditorium
            ['venue_id' => 13, 'event_type_id' => 1, 'event_owner_id' => 1, 'charges_type' => 2, 'charges' => 25000, 'charge_per_capacity' => 180, 'active' => 1],
            ['venue_id' => 13, 'event_type_id' => 1, 'event_owner_id' => 1, 'charges_type' => 1, 'charges' => 35000, 'charge_per_capacity' => 180, 'active' => 1],
            ['venue_id' => 13, 'event_type_id' => 2, 'event_owner_id' => 2, 'charges_type' => 1, 'charges' => 80000, 'charge_per_capacity' => 180, 'active' => 1],
            ['venue_id' => 13, 'event_type_id' => 2, 'event_owner_id' => 2, 'charges_type' => 2, 'charges' => 100000, 'charge_per_capacity' => 180, 'active' => 1],

            // Atrium
            ['venue_id' => 5, 'event_type_id' => 1, 'event_owner_id' => 1, 'charges_type' => 2, 'charges' => 20000, 'charge_per_capacity' => 120, 'active' => 1],
            ['venue_id' => 5, 'event_type_id' => 1, 'event_owner_id' => 1, 'charges_type' => 1, 'charges' => 20000, 'charge_per_capacity' => 120, 'active' => 1],
            ['venue_id' => 5, 'event_type_id' => 2, 'event_owner_id' => 2, 'charges_type' => 1, 'charges' => 40000, 'charge_per_capacity' => 120, 'active' => 1],
            ['venue_id' => 5, 'event_type_id' => 2, 'event_owner_id' => 2, 'charges_type' => 2, 'charges' => 80000, 'charge_per_capacity' => 120, 'active' => 1],
        ];

        // All other venues set to 0
        $otherVenues = [
            2, 4, 6, 7, 8, 9, 10, 11, 12, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 27, 28
        ];

        foreach ($otherVenues as $venue) {
            $venueCharges[] = [
                'venue_id' => $venue,
                'event_type_id' => 1,
                'event_owner_id' => 1,
                'charges_type' => 1,
                'charges' => 0,
                'charge_per_capacity' => 0,
                'active' => 1,
            ];
        }

        DB::table('venue_charges')->insert($venueCharges);
    }
}
