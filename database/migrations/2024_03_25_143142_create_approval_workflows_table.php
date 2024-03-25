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
        Schema::create('approval_workflows', function (Blueprint $table) {
            $table->id();
            $table->char('ulid', 26)->unique();
            $table->unsignedBigInteger('approver_id');
            $table->char('request_ulid', 26);
            $table->unsignedBigInteger('approval_level_id');
            $table->string('description')->nullable();
            $table->boolean('approved')->default(false);
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('approver_id')->references('id')->on('approvers')->onDelete('cascade');
            $table->foreign('request_ulid')->references('ulid')->on('event_requests')->onDelete('cascade');
            $table->foreign('approval_level_id')->references('id')->on('approval_levels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_workflows');
    }
};
