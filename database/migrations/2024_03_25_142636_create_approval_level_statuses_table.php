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
        Schema::create('approval_level_statuses', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->string('status');
            $table->unsignedBigInteger('approval_level_id');
            $table->boolean('is_green_light')->default(false);
            $table->boolean('implies_skip_level')->default(false);
            $table->boolean('implies_revise_action')->default(false);
            $table->boolean('implies_rejection')->default(false);
            $table->boolean('active')->default(true);
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('approval_level_id')->references('id')->on('approval_levels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_level_statuses');
    }
};
