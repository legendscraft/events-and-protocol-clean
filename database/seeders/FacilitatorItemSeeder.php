<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Symfony\Component\Uid\Ulid;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FacilitatorItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $facilitator1 = DB::table('facilitators')->where('name', 'Cafeteria')->value('id');
        $facilitator2 = DB::table('facilitators')->where('name', 'Security')->value('id');

        $data =[
            ['id'=>1,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Breakfast Option 1','description' => 'Breakfast Option 1'],
            ['id'=>2,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Breakfast Option 2','description' => 'Breakfast Option 2'],
            ['id'=>3,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Tea Option 1','description' => '2 tea items (1 Savoury e.g sausage. 1 starch e.g cake), Tea/coffee/chocolate'],
            ['id'=>4,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Tea Option 2','description' => '2 tea items (1 savoury e.g samosa. 1 starch), Juice or fruit, Tea/coffee/chocolate'],
            ['id'=>5,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Tea Option 3','description' => '3 tea items (1 savoury 2 starches e.g arrow root),  Fruits & juice, Tea/coffee/chocolate'],
            ['id'=>6,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Tea Option 4','description' => '4 tea items (1 Savoury, 3 starches), Fruit & juice, Yoghurt, Tea/coffee/chocolate'],
            ['id'=>7,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Lunch and Dinner Option 1','description' => '1 salad, 1 protein (white meat e.g chicken), 2 starch e.g rice, potatoes, Fruits, Juice'],
            ['id'=>8,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Lunch and Dinner Option 2','description' => '2 Salads, 2 proteins (white e.g fish & red e.g beef), 2 starches, 2 desserts, Fruit and cake, Juice/water'],
            ['id'=>9,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Lunch and Dinner Option 3','description' => '3 salads, 3 proteins (1 white e.g pork & 2 red e.g lamb), 3 starches, 3 desserts, Juice/water'],
            ['id'=>10,'facilitator_id'=>$facilitator1,'ulid' => Ulid::generate(),'name' => 'Lunch and Dinner Option 4','description' => 'Soup, 3 salad, 3 proteins, 1 vegetarian protein e.g legumes, 4 starched, 4 desserts'],
            ['id'=>11,'facilitator_id'=>$facilitator2,'ulid' => Ulid::generate(),'name' => 'Parking Spaces (Internal)','description' => 'Allocation of parking spaces for the Internal event'],
            ['id'=>12,'facilitator_id'=>$facilitator2,'ulid' => Ulid::generate(),'name' => 'Parking Spaces (External)','description' => 'Allocation of parking spaces for the External event'],
        ];
        DB::table('facilitator_items')->insert($data);

    }
}
