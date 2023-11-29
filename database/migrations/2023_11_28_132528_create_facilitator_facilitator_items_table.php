<?php

use App\Models\Facilitator;
use App\Models\FacilitatorItem;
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
        Schema::create('facilitator_facilitator_items', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Facilitator::class);
            $table->foreignIdFor(FacilitatorItem::class);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilitator_facilitator_items');
    }
};
