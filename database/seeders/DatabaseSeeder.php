<?php

namespace Database\Seeders;

use App\Models\VenueCharge;
use Illuminate\Database\Seeder;
use Database\Seeders\VenueSeeder;
use Database\Seeders\VenueAreaSeeder;
use Database\Seeders\FacilitatorItemCharge;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $this->call([
            RolesSeeder::class,
            DepartmentsSeeder::class,
            UserSeeder::class,
            TemplateTypesTableSeeder::class,
            CampusesTableSeeder::class,
            VenueTypesTableSeeder::class,
            VenueAreaSeeder::class,
            VenueSeeder::class,
            PermissionsTableSeeder::class,
            PermissionRoleTableSeeder::class,
            ApprovalLevelsSeeder::class,
            ApprovalLevelStatusesSeeder::class,
            ApproverSeeder::class,
            EventCategoriesSeeder::class,
            EventSubCategoriesSeeder::class,
            EventRequestersDepartmentsTableSeeder::class,
            EventTypesSeeder::class,
            EventOwnerSeeder::class,
            FacilitatorSeeder::class,
            FacilitatorItemSeeder::class,
            FacilitatorItemCharge::class,
            VenueChargeSeeder::class,
            FacilitatorApproversSeeder::class,

        ]);
    }
}
