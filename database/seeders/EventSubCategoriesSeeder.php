<?php

namespace Database\Seeders;

use App\Models\EventCategory;
use App\Models\EventSubCategory;
use Illuminate\Database\Seeder;
use Symfony\Component\Uid\Ulid;

class EventSubCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $eventCategories = EventCategory::where('active', 1)->get();

        if (!$eventCategories->isEmpty()) {
            foreach ($eventCategories as $eventCategory) {
                $subCategories = [
                    ['name' => 'Graduation', 'description' => 'Event related to graduation ceremonies.', 'active' => true],
                    ['name' => 'Convocation', 'description' => 'Event related to convocation ceremonies.', 'active' => true],
                    ['name' => 'Induction', 'description' => 'Event related to induction ceremonies.', 'active' => true],
                    ['name' => 'Career Day', 'description' => 'Event related to career guidance.', 'active' => true],
                    ['name' => 'Open Day', 'description' => 'Event related to open days for students.', 'active' => true],
                    ['name' => 'Conference', 'description' => 'Conference event .', 'active' => true],
                    ['name' => 'Symposium', 'description' => 'Symposium event.', 'active' => true],
                    ['name' => 'Guest lecture', 'description' => 'Guest lecture event.', 'active' => true],
                    ['name' => 'Breakfast', 'description' => 'Breakfast event .', 'active' => true],
                    ['name' => 'Launch', 'description' => 'Event related to product launches.', 'active' => true],
                    ['name' => 'Lunch', 'description' => 'Lunch event.', 'active' => true],
                    ['name' => 'Dinner', 'description' => 'Dinner event.', 'active' => true],
                    ['name' => 'Cocktail', 'description' => 'Cocktail event.', 'active' => true],
                    ['name' => 'Special university event', 'description' => 'Special event organized by the university.', 'active' => true],
                    ['name' => 'Benchmarking', 'description' => 'Benchmarking event.', 'active' => true],
                    ['name' => 'Courtesy Call', 'description' => 'Courtesy call event.', 'active' => true],
                    ['name' => 'Party', 'description' => 'Party event.', 'active' => true],
                    ['name' => 'Sports', 'description' => 'Sports event.', 'active' => true],
                    ['name' => 'Seminar', 'description' => 'Seminar event.', 'active' => true],
                    ['name' => 'Webinar', 'description' => 'Webinar event.', 'active' => true],
                ];

                foreach ($subCategories as $subCategory) {
                    // Check if subcategory already exists for this event category
                    if (!EventSubCategory::where('name', $subCategory['name'])->where('event_category_id', $eventCategory->id)->exists()) {
                        $subCategory['event_category_id'] = $eventCategory->id;
                        EventSubCategory::create($subCategory);
                    }
                }
            }
        }
    }
}
