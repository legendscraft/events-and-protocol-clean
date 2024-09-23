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
        Schema::create('event_request_approval_requisitions', function (Blueprint $table) {
            $table->id();
            $table->string('comment')->nullable();
            $table->char('request_ulid', 26);
            $table->unsignedBigInteger('requested_by');
            $table->timestamps();

            $table->foreign('requested_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('request_ulid')->references('ulid')->on('events')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_request_approval_requisitions');
    }
};
