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
        Schema::table('facilitators', function (Blueprint $table) {
            // Add a 'description' field to the table
            $table->text('description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facilitators', function (Blueprint $table) {
            // Reverse the changes made in the 'up' method
            $table->dropColumn('description');
        });
    }
};
