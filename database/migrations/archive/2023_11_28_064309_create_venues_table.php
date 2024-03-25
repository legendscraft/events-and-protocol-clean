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
        Schema::create('venues', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('venue_area_id')->default(1);
            $table->unsignedBigInteger('created_by')->nullable();        
            $table->string('name')->unique();
            $table->string('description')->unique();
            $table->string('capacity')->nullable();
            $table->string('charges')->nullable();
            // 0 => not deleted and 1 => deleted
            $table->boolean('delete_status')->default(0);
            $table->timestamps();
            $table->foreign('venue_area_id')->references('id')->on('venue_areas');
            $table->foreign('created_by')->references('id')->on('users');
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
