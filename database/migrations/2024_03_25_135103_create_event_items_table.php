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
        Schema::create('event_items', function (Blueprint $table) {
            $table->id();
            // $table->char('ulid', 26)->unique();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('facilitator_id');
            $table->unsignedBigInteger('facilitator_item_id');
            $table->unsignedBigInteger('added_by');
            $table->float('units')->nullable();
            $table->decimal('charges', 10, 2)->nullable();
            $table->boolean('approved')->default(false);
            $table->boolean('rejected')->default(0);
            $table->boolean('active')->default(true);
            $table->boolean('replaced')->default(false);
            $table->unsignedBigInteger('replacing_item')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            $table->foreign('facilitator_id')->references('id')->on('facilitators')->onDelete('cascade');
            $table->foreign('facilitator_item_id')->references('id')->on('facilitator_items')->onDelete('cascade');
            $table->foreign('added_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('replacing_item')->references('id')->on('facilitator_items')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_items');
    }
};
