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
   Schema::create('itinerary_days', function (Blueprint $table) {
    $table->id();
    $table->foreignId('itinerary_id')->constrained()->onDelete('cascade');
    $table->integer('day_number');
    $table->string('date')->nullable();               // "Sun, 15 Mar"
    $table->string('service_description')->nullable(); // "Sightseeing / Arrival"
    $table->string('vehicle_type')->nullable();        // From the transport field
    $table->string('destination_title')->nullable();   // Heading
    $table->text('description')->nullable();           // Activities
    $table->timestamps();
});
}

public function down()
{
    Schema::dropIfExists('itinerary_days');
}

};
