<?php

namespace Database\Seeders;

use App\Models\EventType;
use App\Models\Venue;
use App\Models\VenueType;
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
        $eventTypes = EventType::where('active', 1)->get();
        $venues = Venue::where('active', 1)->get();

        $min = 5000; // Minimum value for rand()
        $max = 15000; // Starting maximum value for rand()

        $multiplierValue = 2;

        if($eventTypes->count() > 0){
            foreach($eventTypes as $eventType){

                $randomCharge = rand($min, $max);
                if($venues->count() > 0){
                    foreach($venues as $venue){
                        // Insert data
                        $venueCharge = array(
                            'venue_id' => $venue->id,
                            'event_type_id' => $eventType->id,
                            'charges_type' => null, // Meant to capture whether the charge is per capacity or per venue
                            'charges' => ($randomCharge * $multiplierValue),
                            'charge_per_capacity' => ($randomCharge * $multiplierValue),
                            'active' => 1,
                            'created_at' => Carbon::parse(date('Y-m-d H:i:s')),
                            'updated_at' => Carbon::parse(date('Y-m-d H:i:s')),
                        );
                        DB::table('venue_charges')->insert($venueCharge);
                    }
                }
                // Decrease the upper bound for the next iteration and the multiplier value
                $max--;
                $multiplierValue -= 1;

            }
        }
    }
}
