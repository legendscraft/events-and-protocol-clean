<?php

namespace Database\Seeders;

use App\Models\TemplateType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TemplateTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TemplateType::create([
            'name' => 'Guest List',
            'active' => true,
            'description' => 'This is a list of all the guests attending the event.',

        ]);
    }
}
