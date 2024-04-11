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
        $facilitator1 = DB::table('facilitator_items')->where('name', 'Breakfast Option 1')->value('id');
        $facilitator2 = DB::table('facilitator_items')->where('name', 'Lunch and Dinner Option 1')->value('id');
        $facilitator3 = DB::table('facilitator_items')->where('name', 'Parking Spaces (Internal)')->value('id');
        $event_type1 = DB::table('event_types')->where('name', 'Full Day')->value('id');
        $event_type2 = DB::table('event_types')->where('name', 'Half Day')->value('id');
        $data =[
            ['id'=>1,'facilitator_item_id'=>$facilitator1, 'event_type_id'=>$event_type1,'charges' => 900],
            ['id'=>2,'facilitator_item_id'=>$facilitator2, 'event_type_id'=>$event_type1,'charges' => 1000],
            ['id'=>3,'facilitator_item_id'=>$facilitator3, 'event_type_id'=>$event_type1,'charges' => 0],
        ];
        DB::table('facilitator_item_charges')->insert($data);


    }
}
