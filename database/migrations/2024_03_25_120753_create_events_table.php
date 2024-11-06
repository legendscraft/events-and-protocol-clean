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
            $table->ulid('ulid')->unique();
            $table->string('title');
            $table->dateTime('start');
            $table->dateTime('end');
            $table->text('purpose')->nullable();
            $table->unsignedBigInteger('event_department')->nullable();
            $table->unsignedBigInteger('venue_type')->nullable();
            $table->unsignedBigInteger('event_category')->nullable();
            $table->unsignedBigInteger('event_sub_category')->nullable();
            $table->integer('no_of_attendees')->nullable();
            $table->boolean('vip_present')->default(false);
            $table->unsignedBigInteger('event_type')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('venue')->nullable();
            $table->boolean('approved')->default(false);
            $table->boolean('has_registration_fees')->default(false);
            $table->boolean('active')->default(true);
            $table->boolean('is_email_sent')->default(false);
            $table->boolean('venue_assigned_email_sent')->default(false);
            $table->boolean('is_recurring_notification_sent')->default(false);
            $table->softDeletes();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('event_department')->references('id')->on('departments')->onDelete('set null');
            $table->foreign('event_type')->references('id')->on('event_types')->onDelete('set null');
            $table->foreign('event_category')->references('id')->on('event_categories')->onDelete('set null');
            $table->foreign('event_sub_category')->references('id')->on('event_sub_categories')->onDelete('set null');
            $table->foreign('venue_type')->references('id')->on('venue_types')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('venue')->references('id')->on('venues')->onDelete('set null');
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
