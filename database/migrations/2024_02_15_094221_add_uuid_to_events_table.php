<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->after('id');
        });

        // Retrieve existing records
        $records = DB::table('events')->get();

        foreach ($records as $record) {
            // Generate a unique UUID for each record
            $uuid = (string) \Illuminate\Support\Str::uuid();

            // Update the record with the generated UUID
            DB::table('events')->where('id', $record->id)->update(['uuid' => $uuid]);
        }

        Schema::table('events', function (Blueprint $table) {
            $table->uuid('uuid')->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Define the rollback operation here
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('uuid');
        });
    }
};
