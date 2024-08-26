<?php

namespace Database\Seeders;

use App\Models\EventCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Symfony\Component\Uid\Ulid;

class EventCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $eventCategories = [
            [
                'id'=>1,
                'ulid' => Ulid::generate(),
                'name' => 'Student Events',
                'description' => 'Events for students of the university',
                'active' => true,
                'blended' => false,
            ],
            [
                'id'=>2,
                'ulid' => Ulid::generate(),
                'name' => 'Staff Events',
                'description' => 'Events for staff members of the university',
                'active' => true,
                'blended' => false,
            ],
            [
                'id'=>3,
                'ulid' => Ulid::generate(),
                'name' => 'Alumni Events',
                'description' => 'Events for alumni (former students)',
                'active' => true,
                'blended' => false,
            ],
            [
                'id'=>4,
                'ulid' => Ulid::generate(),
                'name' => 'External Events',
                'description' => 'Events that are external to the university',
                'active' => true,
                'blended' => false,
                'for_external_event_owners' => true,
            ],
            [
                'id'=>5,
                'ulid' => Ulid::generate(),
                'name' => 'Partner Events',
                'description' => 'Events that are in partnership with other organizations',
                'active' => true,
                'blended' => false,
            ],
            [
                'id'=>6,
                'ulid' => Ulid::generate(),
                'name' => 'Blended Events',
                'description' => 'Events that are made up of a mixture of categories',
                'active' => true,
                'blended' => true,
            ],
        ];

        // Loop through the event categories and insert them into the database
        foreach ($eventCategories as $category) {
            EventCategory::create($category);
        }
    }
}
