<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['id' => 1,'name' => 'Admin', 'display_name' => 'Administrator', 'description' => 'Administrator Role', 'created_by' => 1, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 2,'name' => 'EventsAdmin', 'display_name' => 'EventsAdmin', 'description' => 'EventsAdmin Role', 'created_by' => 1, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 3,'name' => 'EventsFacilitator', 'display_name' => 'EventsFacilitator', 'description' => 'EventsFacilitator Role', 'created_by' => 1, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 4,'name' => 'HoD', 'display_name' => 'HoD', 'description' => 'HoD Role', 'created_by' => 1, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 5,'name' => 'BasicUser', 'display_name' => 'BasicUser', 'description' => 'BasicUser Role', 'created_by' => 1, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
            ['id' => 6,'name' => 'Finance', 'display_name' => 'Finance', 'description' => 'Finance Role', 'created_by' => 1, 'created_at' => Carbon::parse(date('Y-m-d H:i:s')),'updated_at' => Carbon::parse(date('Y-m-d H:i:s'))],
        ];

        DB::table('roles')->insert($data);
    }
}
