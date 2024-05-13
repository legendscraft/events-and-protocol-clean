<?php

namespace Database\Seeders;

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
        $facilitatorItemCharges = [
            [
                'facilitator_item_id' => 1,
                'event_type_id' => 1,
                'charges' => 9000.00,
                'created_at' => null,
                'updated_at' => '2024-05-09 09:20:31',
            ],
            [
                'facilitator_item_id' => 7,
                'event_type_id' => 1,
                'charges' => 10000.00,
                'created_at' => null,
                'updated_at' => '2024-05-09 09:20:43',
            ],
            [
                'facilitator_item_id' => 11,
                'event_type_id' => 1,
                'charges' => 0.00,
                'created_at' => null,
                'updated_at' => '2024-05-09 09:20:52',
            ],
            [
                'facilitator_item_id' => 1,
                'event_type_id' => 2,
                'charges' => 5000.00,
                'created_at' => '2024-05-08 18:21:08',
                'updated_at' => '2024-05-08 18:21:08',
            ],
            [
                'facilitator_item_id' => 7,
                'event_type_id' => 2,
                'charges' => 4000.00,
                'created_at' => '2024-05-08 18:21:24',
                'updated_at' => '2024-05-08 18:21:24',
            ],
            [
                'facilitator_item_id' => 11,
                'event_type_id' => 2,
                'charges' => 0.00,
                'created_at' => '2024-05-08 18:21:39',
                'updated_at' => '2024-05-08 18:21:39',
            ],
        ];

        DB::table('facilitator_item_charges')->insert($facilitatorItemCharges);

    }
}
