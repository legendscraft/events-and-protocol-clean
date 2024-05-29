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

        $eventCategories = EventCategory::where('active',1)->get();

        if(!empty($eventCategories)){
            foreach($eventCategories as $eventCategory){
                $subCategories = [
                    ['name' => 'Graduation', 'event_category_id' => $eventCategory->id, 'description' => 'Event related to graduation ceremonies.', 'active' => true],
                    ['name' => 'Convocation', 'event_category_id' => $eventCategory->id, 'description' => 'Event related to convocation ceremonies.', 'active' => true],
                    ['name' => 'Induction', 'event_category_id' => $eventCategory->id, 'description' => 'Event related to induction ceremonies.', 'active' => true],
                    ['name' => 'Career Day', 'event_category_id' => $eventCategory->id, 'description' => 'Event related to career guidance.', 'active' => true],
                    ['name' => 'Open Day', 'event_category_id' => $eventCategory->id, 'description' => 'Event related to open days for students.', 'active' => true],
                    ['name' => 'Conference', 'event_category_id' => $eventCategory->id, 'description' => 'Conference event .', 'active' => true],
                    ['name' => 'Symposium', 'event_category_id' => $eventCategory->id, 'description' => 'Symposium event.', 'active' => true],
                    ['name' => 'Guest lecture', 'event_category_id' => $eventCategory->id, 'description' => 'Guest lecture event.', 'active' => true],
                    ['name' => 'Breakfast', 'event_category_id' => $eventCategory->id, 'description' => 'Breakfast event .', 'active' => true],
                    ['name' => 'Launch', 'event_category_id' => $eventCategory->id, 'description' => 'Event related to product launches.', 'active' => true],
                    ['name' => 'Lunch', 'event_category_id' => $eventCategory->id, 'description' => 'Lunch event.', 'active' => true],
                    ['name' => 'Dinner', 'event_category_id' => $eventCategory->id, 'description' => 'Dinner event.', 'active' => true],
                    ['name' => 'Cocktail', 'event_category_id' => $eventCategory->id, 'description' => 'Cocktail event.', 'active' => true],
                    ['name' => 'Special university event', 'event_category_id' => $eventCategory->id, 'description' => 'Special event organized by the university.', 'active' => true],
                    ['name' => 'Benchmarking', 'event_category_id' => $eventCategory->id, 'description' => 'Benchmarking event.', 'active' => true],
                    ['name' => 'Courtesy Call', 'event_category_id' => $eventCategory->id, 'description' => 'Courtesy call event.', 'active' => true],
                    ['name' => 'Party', 'event_category_id' => $eventCategory->id, 'description' => 'Party event.', 'active' => true],
                    ['name' => 'Sports', 'event_category_id' => $eventCategory->id, 'description' => 'Sports event.', 'active' => true],
                    ['name' => 'Seminar', 'event_category_id' => $eventCategory->id, 'description' => 'Seminar event.', 'active' => true],
                    ['name' => 'Webinar', 'event_category_id' => $eventCategory->id, 'description' => 'Webinar event.', 'active' => true],
                ];
                shuffle($subCategories);
                foreach ($subCategories as $subCategory) {
                    EventSubCategory::create($subCategory);
                }
            }
        }
    }
}
