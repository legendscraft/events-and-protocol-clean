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
        Schema::create('venue_areas', function (Blueprint $table) {
            $table->id();  
            $table->unsignedBigInteger('created_by')->nullable();        
            $table->string('name')->unique();
            $table->string('description')->unique();
            // internal => 0 external => 1
            $table->boolean('location')->default(0);
            $table->timestamps();
            $table->boolean('delete_status')->default(0);
            $table->foreign('created_by')->references('id')->on('users');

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
