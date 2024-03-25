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
        Schema::create('facilitator_approvers', function (Blueprint $table) {
            $table->unsignedBigInteger('facilitator_id');
            $table->ulid('ulid')->unique();
            $table->unsignedBigInteger('approver_id');
            $table->boolean('active')->nullable();
            $table->timestamps();
            $table->foreign('facilitator_id')->references('id')->on('facilitators');
            $table->foreign('approver_id')->references('id')->on('users');
            $table->primary(['facilitator_id', 'approver_id']); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilitator_approvers');
    }
};
