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
                'charges' => 9000.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 7,
                'event_type_id' => 1,
                'charges' => 10000.00,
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
                'facilitator_item_id' => 1,
                'event_type_id' => 2,
                'charges' => 5000.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 7,
                'event_type_id' => 2,
                'charges' => 4000.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 11,
                'event_type_id' => 2,
                'charges' => 0.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 17,
                'event_type_id' => 1,
                'charges' => 700.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
            [
                'facilitator_item_id' => 17,
                'event_type_id' => 2,
                'charges' => 1400.00,
                'created_at' => Carbon::parse(date('Y-m-d h:i:s')),
                'updated_at' => Carbon::parse(date('Y-m-d h:i:s')),
            ],
        ];

        DB::table('facilitator_item_charges')->insert($facilitatorItemCharges);

    }
}
