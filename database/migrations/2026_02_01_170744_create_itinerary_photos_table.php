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
    Schema::create('itinerary_photos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('itinerary_day_id')->constrained('itinerary_days')->onDelete('cascade');
        $table->string('photo_path');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('itinerary_photos');

}

};
