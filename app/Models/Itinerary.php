<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Itinerary extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_name', 
        'brand_name',           // <$BRAND_NAME> [cite: 3]
        'itinerary_number', 
        'start_date', 
        'pricing', 
        'transportation', 
        'total_amt', 
        'end_date', 
        'pax',                  // Pax [cite: 15]
        'total_amt',            // Quote Price [cite: 19]
        'currency',             // Total (<$currency>) [cite: 20]
        'terms_conditions',     // Terms & Conditions [cite: 101]
        'cancellation_policy',  // Cancellation Policy [cite: 103]
        'additional_expenses',
        'exclusions',
        'inclusions',   // Additional Expenses [cite: 104]
    ];

    /**
     * Relationship for Accommodations (Page 2 of PDF)
     */
    public function hotels()
    {
        return $this->hasMany(Hotel::class);
    }

    /**
     * Relationship for Day Wise Itinerary (Page 4-5 of PDF)
     */
    public function days()
    {
        return $this->hasMany(ItineraryDay::class);
    }
}