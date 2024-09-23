<?php

namespace Database\Seeders;

use App\Models\EventOwnerType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Symfony\Component\Uid\Ulid;

class EventOwnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $eventOwners = [
            [
                'id'=>1,
                'ulid' => Ulid::generate(),
                'name' => 'Internal',
                'description' => 'Events owned by Strathmore, such as those organized by schools or departments.',
                'active' => true,
                'is_for_external_owners' => false,
            ],
            [
                'id'=>2,
                'ulid' => Ulid::generate(),
                'name' => 'External',
                'description' => 'Events owned by external entities, such as Microsoft or Zamara.',
                'active' => true,
                'is_for_external_owners' => true,
            ],
        ];

        // Loop through the event types and insert them into the database
        foreach ($eventOwners as $type) {
            EventOwnerType::create($type);
        }
    }
}
