<?php

use App\Models\ApprovalLevel;
use App\Models\Approver;
use App\Models\Event;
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
        Schema::create('email_checkers', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(ApprovalLevel::class);
            $table->foreignIdFor(Event::class);
            $table->boolean('is_email_sent')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_checkers');
    }
};
