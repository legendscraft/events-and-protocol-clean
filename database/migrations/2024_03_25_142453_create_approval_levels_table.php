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
        Schema::create('approval_levels', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->string('level');
            $table->string('slug')->unique()->nullable();
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('position');
            $table->boolean('can_upload_files')->default(true);
            $table->boolean('is_facilitator_approver')->default(false);
            $table->boolean('is_requester_confirmation')->default(false);
            $table->boolean('is_admin_approver')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_levels');
    }
};
