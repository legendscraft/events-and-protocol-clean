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
        Schema::table('guests', function (Blueprint $table) {
            $table->string('surname')->nullable()->change();
            $table->string('other_names')->nullable()->change();
            $table->string('id_passport_number')->nullable()->change();
            $table->string('phone_number')->nullable()->change();
            $table->string('vehicle_no_plate')->nullable()->change();
            $table->string('is_vip')->nullable()->change();
            $table->unsignedBigInteger('event_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            //
        });
    }
};
