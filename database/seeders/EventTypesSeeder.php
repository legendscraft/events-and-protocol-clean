<?php

namespace Database\Seeders;

use App\Models\EventType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Symfony\Component\Uid\Ulid;

class EventTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $eventTypes = [
            [
                'id'=>1,
                'ulid' => (new Ulid())->toRfc4122(),
                'name' => 'Full Day',
                'description' => 'Event lasting for a full day',
                'active' => true,
            ],
            [
                'id'=>2,
                'ulid' => (new Ulid())->toRfc4122(),
                'name' => 'Half Day',
                'description' => 'Event lasting for half a day',
                'active' => true,
            ],
        ];

        // Loop through the event types and insert them into the database
        foreach ($eventTypes as $type) {
            EventType::create($type);
        }
    }
}
