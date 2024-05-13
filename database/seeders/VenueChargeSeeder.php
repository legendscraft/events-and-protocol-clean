<?php

namespace Database\Seeders;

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
                'venue_id' => 5,
                'event_type_id' => 1,
                'charges_type' => null,
                'charges' => 10000.00,
                'charge_per_capacity' => 10000,
                'active' => 1,
                'created_at' => '2024-05-08 17:36:33',
                'updated_at' => '2024-05-08 17:36:33',
            ],
            [
                'venue_id' => 5,
                'event_type_id' => 2,
                'charges_type' => null,
                'charges' => 5000.00,
                'charge_per_capacity' => 5000,
                'active' => 1,
                'created_at' => '2024-05-08 17:36:49',
                'updated_at' => '2024-05-08 17:36:49',
            ],
            [
                'venue_id' => 1,
                'event_type_id' => 1,
                'charges_type' => null,
                'charges' => 50000.00,
                'charge_per_capacity' => 50000,
                'active' => 1,
                'created_at' => '2024-05-08 17:37:24',
                'updated_at' => '2024-05-08 17:37:24',
            ],
            [
                'venue_id' => 1,
                'event_type_id' => 2,
                'charges_type' => null,
                'charges' => 30000.00,
                'charge_per_capacity' => 30000,
                'active' => 1,
                'created_at' => '2024-05-08 17:37:41',
                'updated_at' => '2024-05-08 17:37:41',
            ],
            [
                'venue_id' => 2,
                'event_type_id' => 1,
                'charges_type' => null,
                'charges' => 70000.00,
                'charge_per_capacity' => 70000,
                'active' => 1,
                'created_at' => '2024-05-08 17:37:59',
                'updated_at' => '2024-05-08 17:37:59',
            ],
            [
                'venue_id' => 2,
                'event_type_id' => 2,
                'charges_type' => null,
                'charges' => 40000.00,
                'charge_per_capacity' => 40000,
                'active' => 1,
                'created_at' => '2024-05-08 17:38:15',
                'updated_at' => '2024-05-08 17:38:15',
            ],
            [
                'venue_id' => 3,
                'event_type_id' => 1,
                'charges_type' => null,
                'charges' => 40000.00,
                'charge_per_capacity' => 40000,
                'active' => 1,
                'created_at' => '2024-05-08 17:38:30',
                'updated_at' => '2024-05-08 17:38:30',
            ],
            [
                'venue_id' => 3,
                'event_type_id' => 2,
                'charges_type' => null,
                'charges' => 20000.00,
                'charge_per_capacity' => 20000,
                'active' => 1,
                'created_at' => '2024-05-08 17:38:44',
                'updated_at' => '2024-05-08 17:38:44',
            ],
            [
                'venue_id' => 4,
                'event_type_id' => 1,
                'charges_type' => null,
                'charges' => 45000.00,
                'charge_per_capacity' => 45000,
                'active' => 1,
                'created_at' => '2024-05-08 17:39:01',
                'updated_at' => '2024-05-08 17:39:01',
            ],
            [
                'venue_id' => 4,
                'event_type_id' => 2,
                'charges_type' => null,
                'charges' => 25000.00,
                'charge_per_capacity' => 25000,
                'active' => 1,
                'created_at' => '2024-05-08 17:39:15',
                'updated_at' => '2024-05-08 17:39:15',
            ],
            [
                'venue_id' => 6,
                'event_type_id' => 1,
                'charges_type' => null,
                'charges' => 80000.00,
                'charge_per_capacity' => 80000,
                'active' => 1,
                'created_at' => '2024-05-08 17:39:50',
                'updated_at' => '2024-05-08 17:39:50',
            ],
            [
                'venue_id' => 6,
                'event_type_id' => 2,
                'charges_type' => null,
                'charges' => 50000.00,
                'charge_per_capacity' => 50000,
                'active' => 1,
                'created_at' => '2024-05-08 17:40:04',
                'updated_at' => '2024-05-08 17:40:04',
            ],
            [
                'venue_id' => 7,
                'event_type_id' => 1,
                'charges_type' => null,
                'charges' => 25000.00,
                'charge_per_capacity' => 25000,
                'active' => 1,
                'created_at' => '2024-05-08 17:40:24',
                'updated_at' => '2024-05-08 17:40:24',
            ],
            [
                'venue_id' => 7,
                'event_type_id' => 2,
                'charges_type' => null,
                'charges' => 15000.00,
                'charge_per_capacity' => 15000,
                'active' => 1,
                'created_at' => '2024-05-08 17:40:40',
                'updated_at' => '2024-05-08 17:40:40',
            ],
            [
                'venue_id' => 8,
                'event_type_id' => 1,
                'charges_type' => null,
                'charges' => 27000.00,
                'charge_per_capacity' => 27000,
                'active' => 1,
                'created_at' => '2024-05-08 17:41:04',
                'updated_at' => '2024-05-08 17:41:04',
            ],
            [
                'venue_id' => 8,
                'event_type_id' => 2,
                'charges_type' => null,
                'charges' => 17000.00,
                'charge_per_capacity' => 17000,
                'active' => 1,
                'created_at' => '2024-05-08 17:41:19',
                'updated_at' => '2024-05-08 17:41:19',
            ],
        ];

        // Insert data into the table
        DB::table('venue_charges')->insert($venueCharges);
    }
}
