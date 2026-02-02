<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    //
    protected $fillable = [
        'night_order',
        'itinerary_id',
        'day',
        'date',                 // For "Sun, 15 Mar" [cite: 50]
        'destination_name',     // <$DESTINATION.1> [cite: 64]
        'hotel_name',           // <$HOTEL_NAME> [cite: 64]
        'meal_plan',            // <$MEAL_PLAN> [cite: 64]
        'rooms_count',          // <$ROOMS_COUNT> [cite: 64]
        'vehicle_type',         // <$vehical_type> [cite: 50]
        'description' ,          // <$activity_description> [cite: 67]
        'image'                 // Image URL [cite: 110]
    ];
}
