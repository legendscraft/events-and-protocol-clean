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
        $subCategories = [
            ['id'=>1,'name' => 'Graduation', 'description' => 'Event related to graduation ceremonies.', 'active' => true],
            ['id'=>2,'name' => 'Convocation', 'description' => 'Event related to convocation ceremonies.', 'active' => true],
            ['id'=>3,'name' => 'Induction', 'description' => 'Event related to induction ceremonies.', 'active' => true],
            ['id'=>4,'name' => 'Career Day', 'description' => 'Event related to career guidance.', 'active' => true],
            ['id'=>5,'name' => 'Open Day', 'description' => 'Event related to open days for students.', 'active' => true],
            ['id'=>6,'name' => 'Conference', 'description' => 'Conference event .', 'active' => true],
            ['id'=>7,'name' => 'Symposium', 'description' => 'Symposium event.', 'active' => true],
            ['id'=>8,'name' => 'Guest lecture', 'description' => 'Guest lecture event.', 'active' => true],
            ['id'=>9,'name' => 'Breakfast', 'description' => 'Breakfast event .', 'active' => true],
            ['id'=>10,'name' => 'Launch', 'description' => 'Event related to product launches.', 'active' => true],
            ['id'=>11,'name' => 'Lunch', 'description' => 'Lunch event.', 'active' => true],
            ['id'=>12,'name' => 'Dinner', 'description' => 'Dinner event.', 'active' => true],
            ['id'=>13,'name' => 'Cocktail', 'description' => 'Cocktail event.', 'active' => true],
            ['id'=>14,'name' => 'Special university event', 'description' => 'Special event organized by the university.', 'active' => true],
            ['id'=>15,'name' => 'Benchmarking', 'description' => 'Benchmarking event.', 'active' => true],
            ['id'=>16,'name' => 'Courtesy Call', 'description' => 'Courtesy call event.', 'active' => true],
            ['id'=>17,'name' => 'Party', 'description' => 'Party event.', 'active' => true],
            ['id'=>18,'name' => 'Sports', 'description' => 'Sports event.', 'active' => true],
            ['id'=>19,'name' => 'Seminar', 'description' => 'Seminar event.', 'active' => true],
            ['id'=>20,'name' => 'Webinar', 'description' => 'Webinar event.', 'active' => true],
        ];

        $categories = EventCategory::all();
        // Loop through the categories
        foreach ($categories as $category) {
            EventSubCategory::insert(array_map(function($subCategory) use ($category) {
                return [
                    'ulid' => Ulid::generate(),
                    'event_category_id' => $category->id,
                    'name' => $subCategory['name'],
                    'description' => $subCategory['description'],
                    'active' => $subCategory['active'],
                ];
            }, $subCategories));
        }
    }
}
