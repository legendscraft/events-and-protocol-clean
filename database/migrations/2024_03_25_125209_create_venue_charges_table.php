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
        Schema::create('venue_charges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('venue_id');
            $table->unsignedBigInteger('event_type_id');
            $table->unsignedBigInteger('event_owner_id');
            $table->unsignedBigInteger('charges_type')->nullable();
            $table->decimal('charges', 10, 2)->nullable();
            $table->integer('charge_per_capacity')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->foreign('venue_id')->references('id')->on('venues');
            $table->foreign('event_type_id')->references('id')->on('event_types');
            $table->foreign('event_owner_id')->references('id')->on('event_owner_types');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venues_charges');
    }
};
