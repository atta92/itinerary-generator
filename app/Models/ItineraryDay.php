<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItineraryDay extends Model
{
    use HasFactory;

    // Add the missing fields here
    protected $fillable = [
        'day_number',
        'itinerary_id',
        'date',                // Added
        'service_description', // Added
        'vehicle_type',        // Added
        'destination_title',   // Added
        'description',
    ];


    public function photos()
    {
        return $this->hasMany(ItineraryPhoto::class);
    }

    public function itinerary()
    {
        return $this->belongsTo(Itinerary::class);
    }
}