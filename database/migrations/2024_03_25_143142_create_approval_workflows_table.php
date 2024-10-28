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
            $table->ulid('ulid')->unique();
            $table->unsignedBigInteger('approver_id');
            $table->unsignedBigInteger('approval_level_status_id');
            $table->char('request_ulid', 26);
            $table->unsignedBigInteger('approval_level_id');
            $table->string('description')->nullable();
            $table->string('comment')->nullable();
            $table->boolean('approved')->default(false);
            $table->unsignedBigInteger('action_by');
            $table->boolean('is_email_sent')->default(false);
            $table->boolean('is_relegated')->default(false);
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('action_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('approver_id')->references('id')->on('approvers')->onDelete('cascade');
            $table->foreign('request_ulid')->references('ulid')->on('events')->onDelete('cascade');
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
