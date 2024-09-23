<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('venues', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->unsignedBigInteger('venue_area')->nullable();
            $table->foreign('venue_area')->references('id')->on('venue_areas');
            $table->integer('capacity')->nullable();
            $table->boolean('requires_approval')->default(true);
            $table->boolean('requires_notification')->default(false);
            $table->integer('min_booking_hours')->default(0);
            $table->boolean('active')->default(false);
            $table->boolean('is_a_cafeteria')->default(false);
            $table->boolean('default_display_managed_venues')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venues');
    }
};
