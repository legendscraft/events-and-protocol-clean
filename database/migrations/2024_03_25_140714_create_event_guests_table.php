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
        Schema::create('event_guests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->ulid('ulid')->unique();
            $table->string('last_name')->nullable();
            $table->string('first_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->boolean('is_vip')->default(false);
            $table->string('id_passport_no')->nullable();
            $table->string('type')->nullable();
            $table->string('file_path')->nullable();
            $table->string('comment')->nullable();
            $table->boolean('via_fileupload')->default(false);
            $table->boolean('consent')->default(false);
            $table->timestamps();
            $table->foreign('event_id')->references('id')->on('events');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_guests');
    }
};
