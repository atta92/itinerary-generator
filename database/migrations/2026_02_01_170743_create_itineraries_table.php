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
    Schema::create('itineraries', function (Blueprint $table) {
        $table->id();
        $table->string('client_name');
        $table->string('brand_name');
        $table->string('pax');
        $table->string('itinerary_number')->unique();
        $table->date('start_date');
        $table->date('end_date');
        $table->decimal('pricing', 10, 2);
        $table->string('transportation');
        $table->string('total_amt');
        $table->string('currency');
        $table->longText('terms_conditions')->nullable();
        $table->longText('cancellation_policy')->nullable();
        $table->longText('additional_expenses')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('itineraries');
    }

};
