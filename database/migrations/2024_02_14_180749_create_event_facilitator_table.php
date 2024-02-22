<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
        Schema::create('event_facilitator', function (Blueprint $table) {
            // Foreign key for the event_id column
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');

            // Foreign key for the facilitator_id column
            $table->foreignId('facilitator_id')->constrained('facilitators')->onDelete('cascade');

            // Add any other columns needed in the associative table

            // Primary key
            $table->primary(['event_id', 'facilitator_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('event_facilitator');
    }
};
