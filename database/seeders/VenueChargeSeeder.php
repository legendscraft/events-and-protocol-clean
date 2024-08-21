<?php

namespace Database\Seeders;

use App\Models\EventOwnerType;
use App\Models\EventType;
use App\Models\Venue;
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
        $eventOwners = EventOwnerType::where('active', 1)->get();
        $venues = Venue::where('active', 1)->get();

        $min = 5000; // Minimum value for rand()
        $max = 15000; // Starting maximum value for rand()
        $multiplierValue = 2;

        if ($eventTypes->count() > 0) {
            foreach ($eventTypes as $eventType) {
                $randomCharge = rand($min, $max);

                if ($venues->count() > 0) {
                    foreach ($venues as $venue) {
                        if ($eventOwners->count() > 0) {
                            foreach ($eventOwners as $eventOwner) {
                                // Insert data
                                $venueCharge = array(
                                    'venue_id' => $venue->id,
                                    'event_type_id' => $eventType->id,
                                    'event_owner_id' => $eventOwner->id,
                                    'charges_type' => null, // Meant to capture whether the charge is per capacity or per venue
                                    'charges' => ($randomCharge * $multiplierValue),
                                    'charge_per_capacity' => ($randomCharge * $multiplierValue),
                                    'active' => 1,
                                    'created_at' => Carbon::now(),
                                    'updated_at' => Carbon::now(),
                                );
                                DB::table('venue_charges')->insert($venueCharge);
                            }
                        }
                    }
                }

                // Decrease the upper bound for the next iteration and the multiplier value
                $max--;
                $multiplierValue -= 1;
            }
        }
    }
}
