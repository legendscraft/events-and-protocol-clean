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
        Schema::create('event_items_management', function (Blueprint $table) {
            $table->id();
            $table->char('event_ulid', 26);
            $table->unsignedBigInteger('actioned_by');
            $table->unsignedBigInteger('facilitator_item_id');
            $table->boolean('action')->default(false);
            $table->string('comment')->nullable();
            $table->timestamps();

            $table->foreign('actioned_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('event_ulid')->references('ulid')->on('events')->onDelete('cascade');
            $table->foreign('facilitator_item_id')->references('id')->on('facilitator_items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_items_management');
    }
};
