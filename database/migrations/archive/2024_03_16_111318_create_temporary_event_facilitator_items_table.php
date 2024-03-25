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
        Schema::create('temporary_event_facilitator_items', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('event_id')->unsigned();
            $table->bigInteger('facilitator_item_id')->unsigned();
            $table->integer('requested_units')->nullable();
            $table->timestamps();

            $table->foreign('event_id')->references('id')->on('events')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('facilitator_item_id')->references('id')->on('facilitator_items')
                ->onUpdate('cascade')->onDelete('cascade');

            // $table->primary(['event_id', 'facilitator_item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temporary_event_facilitator_items_table');
    }
};
