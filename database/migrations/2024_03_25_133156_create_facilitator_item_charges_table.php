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
        Schema::create('facilitator_item_charges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facilitator_item_id');
            $table->unsignedBigInteger('event_type_id');
            $table->decimal('charges',10,2)->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->foreign('facilitator_item_id')->references('id')->on('facilitator_items');
            $table->foreign('event_type_id')->references('id')->on('event_types');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilitator_item_charges');
    }
};
