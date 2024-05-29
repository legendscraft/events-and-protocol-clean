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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->unsignedBigInteger('guest_id')->nullable();
            $table->unsignedBigInteger('event_id')->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('phone_number');
            $table->string('merchant_request_id')->nullable();
            $table->string('description')->nullable();
            $table->string('reference_code')->nullable();
            $table->string('status')->default('pending'); 
            $table->string('method')->default('mpesa'); 
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('event_id')->references('id')->on('events')->onDelete('set null');
            $table->foreign('guest_id')->references('id')->on('event_guests')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
