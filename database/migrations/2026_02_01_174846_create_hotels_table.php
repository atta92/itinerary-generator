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
      Schema::create('hotels', function (Blueprint $table) {
    $table->id();
    $table->foreignId('itinerary_id')->constrained()->onDelete('cascade');
    $table->string('night_order');      // e.g., "1st", "1st & 2nd"
    $table->string('destination_name'); // Location/City
    $table->string('hotel_name');
    $table->string('meal_plan')->nullable();
    $table->string('rooms_count')->nullable(); // Room Details
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
