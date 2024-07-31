<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FacilitatorItemCharge extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //----------------------Set the Default Time Zone
        date_default_timezone_set(env('DEFAULT_TIME_ZONE'));

        $facilitatorItemCharges = [
            [
                'facilitator_item_id' => 1,
                'event_type_id' => 1,
                'charges' => 900.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
           [
                'facilitator_item_id' => 2,
                'event_type_id' => 1,
                'charges' => 1350.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 3,
                'event_type_id' => 1,
                'charges' => 300.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
           [
                'facilitator_item_id' => 4,
                'event_type_id' => 1,
                'charges' => 350.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 5,
                'event_type_id' => 1,
                'charges' => 500.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
           [
                'facilitator_item_id' => 6,
                'event_type_id' => 1,
                'charges' => 600.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 7,
                'event_type_id' => 1,
                'charges' => 1000.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 8,
                'event_type_id' => 1,
                'charges' => 1350.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 9,
                'event_type_id' => 1,
                'charges' => 1800.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 10,
                'event_type_id' => 1,
                'charges' => 2500.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 18,
                'event_type_id' => 1,
                'charges' => 900.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
           [
                'facilitator_item_id' => 19,
                'event_type_id' => 1,
                'charges' => 1100.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 20,
                'event_type_id' => 1,
                'charges' => 1300.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 21,
                'event_type_id' => 1,
                'charges' => 1550.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 22,
                'event_type_id' => 1,
                'charges' => 1600.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 23,
                'event_type_id' => 1,
                'charges' => 1750.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 1,
                'event_type_id' => 2,
                'charges' => 900.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
           [
                'facilitator_item_id' => 2,
                'event_type_id' => 2,
                'charges' => 1350.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 3,
                'event_type_id' => 2,
                'charges' => 300.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
           [
                'facilitator_item_id' => 4,
                'event_type_id' => 2,
                'charges' => 350.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 5,
                'event_type_id' => 2,
                'charges' => 500.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
           [
                'facilitator_item_id' => 6,
                'event_type_id' => 2,
                'charges' => 600.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 7,
                'event_type_id' => 2,
                'charges' => 1000.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 8,
                'event_type_id' => 2,
                'charges' => 1350.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 9,
                'event_type_id' => 2,
                'charges' => 1800.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 10,
                'event_type_id' => 2,
                'charges' => 2500.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 18,
                'event_type_id' => 2,
                'charges' => 900.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
           [
                'facilitator_item_id' => 19,
                'event_type_id' => 2,
                'charges' => 1100.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 20,
                'event_type_id' => 2,
                'charges' => 1300.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 21,
                'event_type_id' => 2,
                'charges' => 1550.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 22,
                'event_type_id' => 2,
                'charges' => 1600.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 23,
                'event_type_id' => 2,
                'charges' => 2500.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 24,
                'event_type_id' => 1,
                'charges' => 1800.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 25,
                'event_type_id' => 1,
                'charges' => 2000.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 26,
                'event_type_id' => 1,
                'charges' => 1600.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 27,
                'event_type_id' => 1,
                'charges' => 3000.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 24,
                'event_type_id' => 2,
                'charges' => 1800.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 25,
                'event_type_id' => 2,
                'charges' => 2000.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 26,
                'event_type_id' => 2,
                'charges' => 1600.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 27,
                'event_type_id' => 2,
                'charges' => 3000.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],

            [
                'facilitator_item_id' => 11,
                'event_type_id' => 1,
                'charges' => 0.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 12,
                'event_type_id' => 2,
                'charges' => 0.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 11,
                'event_type_id' => 1,
                'charges' => 0.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 12,
                'event_type_id' => 2,
                'charges' => 0.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 17,
                'event_type_id' => 1,
                'charges' => 500.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 17,
                'event_type_id' => 2,
                'charges' => 500.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 27,
                'event_type_id' => 1,
                'charges' => 2000.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 28,
                'event_type_id' => 1,
                'charges' => 3500.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 29,
                'event_type_id' => 1,
                'charges' => 500.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 30,
                'event_type_id' => 1,
                'charges' => 1500.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 27,
                'event_type_id' => 2,
                'charges' => 2000.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 28,
                'event_type_id' => 2,
                'charges' => 3500.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 29,
                'event_type_id' => 2,
                'charges' => 500.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 30,
                'event_type_id' => 2,
                'charges' => 1500.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
        ];

        DB::table('facilitator_item_charges')->insert($facilitatorItemCharges);

    }
}
