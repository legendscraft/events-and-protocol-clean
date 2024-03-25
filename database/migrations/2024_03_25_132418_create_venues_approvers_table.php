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
        Schema::create('venue_approvers', function (Blueprint $table) {
            $table->unsignedBigInteger('venue_id');
            $table->unsignedBigInteger('approver_id');
            $table->boolean('active')->nullable();
            $table->timestamps();
            $table->foreign('venue_id')->references('id')->on('venues');
            $table->foreign('approver_id')->references('id')->on('users');
            $table->primary(['venue_id', 'approver_id']); 

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venues_approvers');
    }
};
