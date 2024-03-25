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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('purpose')->nullable();
            $table->boolean('vip_present')->default(false);
            $table->dateTime('start');
            $table->dateTime('end');
            $table->unsignedBigInteger('no_of_attendees');
            $table->boolean('hod_approved')->default(false);
            $table->boolean('event_admin_approved')->default(false);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('facilitator_id');
            $table->unsignedBigInteger('venue');
            $table->foreign('venue')->references('id')->on('venues');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('facilitator_id')->references('id')->on('facilitators');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
