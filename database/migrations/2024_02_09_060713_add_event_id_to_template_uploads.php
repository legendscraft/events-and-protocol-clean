<?php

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
            Schema::table('template_uploads', function (Blueprint $table) {
//                $table->foreignIdFor(Event::class)->constrained();
                $table->foreignIdFor(Event::class)->nullable();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('template_uploads', function (Blueprint $table) {
            //
        });
    }
};
