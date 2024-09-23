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
        Schema::create('venue_areas', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->unsignedBigInteger('venue_type');
            $table->unsignedBigInteger('campus');
            $table->boolean('active')->default(true);
            $table->boolean('managed_locally')->default(false);
            $table->timestamps();
            $table->foreign('venue_type')->references('id')->on('venue_types');
            $table->foreign('campus')->references('id')->on('campuses');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venue_areas');
    }
};
