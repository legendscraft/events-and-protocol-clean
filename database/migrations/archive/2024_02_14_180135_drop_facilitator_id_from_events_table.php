<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, drop the foreign key constraint
        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['facilitator_id']);
        });

        // Then, drop the column
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('facilitator_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // To rollback the migration, recreate the column and foreign key
        Schema::table('events', function (Blueprint $table) {
            $table->string('facilitator_id');
            $table->foreign('facilitator_id')->references('id')->on('facilitators');
        });
    }
};
