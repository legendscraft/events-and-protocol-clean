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
                'ulid' => (new Ulid())->toRfc4122(),
                'name' => 'Student Events',
                'description' => 'Events for students of the university',
                'active' => true,
            ],
            [
                'id'=>2,
                'ulid' => (new Ulid())->toRfc4122(),
                'name' => 'Staff Events',
                'description' => 'Events for staff members of the university',
                'active' => true,
            ],
            [
                'id'=>3,
                'ulid' => (new Ulid())->toRfc4122(),
                'name' => 'Alumni Events',
                'description' => 'Events for alumni (former students)',
                'active' => true,
            ],
            [
                'id'=>4,
                'ulid' => (new Ulid())->toRfc4122(),
                'name' => 'External Events',
                'description' => 'Events that are external to the university',
                'active' => true,
            ],
            [
                'id'=>5,
                'ulid' => (new Ulid())->toRfc4122(),
                'name' => 'Partner Events',
                'description' => 'Events that are in partnership with other organizations',
                'active' => true,
            ],
        ];

        // Loop through the event categories and insert them into the database
        foreach ($eventCategories as $category) {
            EventCategory::create($category);
        }
    }
}
