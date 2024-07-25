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
        Schema::create('facilitator_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facilitator_id');
            $table->ulid('ulid')->unique();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->boolean('is_sharable')->default(false);
            $table->boolean('outsourced')->default(false);
            // $table->decimal('charges', 10, 2)->nullable();
            $table->timestamps();
            $table->foreign('facilitator_id')->references('id')->on('facilitators');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilitator_items');
    }
};
