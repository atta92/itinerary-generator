<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PDF;

class ItineraryController extends Controller
{
    public function generate()
    {
        // Sample dynamic data
        $itinerary = [
            'client_name' => 'John Doe',
            'itinerary_number' => 'ITN-2026-001',
            'start_date' => '2026-02-10',
            'end_date' => '2026-02-13',
            'pricing' => '$1500',
            'transportation' => 'Car',
            'days' => [
                [
                    'day' => 1,
                    'destinations' => ['Destination A'],
                    'description' => 'Sightseeing and museum visit.',
                    'photos' => ['destinationA1.jpg', 'destinationA2.jpg'],
                    'routes' => ['Hotel → Destination A'],
                ],
                [
                    'day' => 2,
                    'destinations' => ['Destination B'],
                    'description' => 'Beach and water activities.',
                    'photos' => ['destinationB1.jpg'],
                    'routes' => ['Destination A → Destination B'],
                ],
            ],
        ];

        $pdf = PDF::loadView('itinerary.template', compact('itinerary'));

        return $pdf->download('itinerary_'.$itinerary['itinerary_number'].'.pdf');
    }

    public function create()
    {
        return view('itinerary.create');
    }

    public function store(Request $request)
    {
        // 1. Create main itinerary
        $itinerary = Itinerary::create([
            'client_name' => $request->client_name,
            'brand_name' => $request->brand_name,
            // Generated automatically as requested
            'itinerary_number' => 'ITN-'.strtoupper(Str::random(5)),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'pax' => $request->pax,
            'total_amt' => $request->pricing,
            'pricing' => $request->pricing,
            'transportation' => $request->transportation,
            'currency' => $request->currency ?? 'USD',
            'cancellation_policy' => $request->cancellation_policy,
            'additional_expenses' => $request->additional_expenses,
            'terms_conditions' => $request->terms_conditions,
            // ADDED: New fields from the updated form
            'inclusions' => $request->inclusions,
            'exclusions' => $request->exclusions,
        ]);

        // 2. Handle Hotels (Mapping form 'destination' and 'rooms' to DB)
        if ($request->has('hotels')) {
            foreach ($request->hotels as $index => $hotel) {
                $imagePath = null;

                // Check for hotel-specific image upload
                if ($request->hasFile("hotels.$index.image")) {
                    $file = $request->file("hotels.$index.image");
                    $imagePath = $file->store('hotels', 'public');
                }

                $itinerary->hotels()->create([
                    'night_order' => $hotel['night_order'],
                    'destination_name' => $hotel['destination'],
                    'hotel_name' => $hotel['name'],
                    'meal_plan' => $hotel['meal_plan'],
                    'rooms_count' => $hotel['rooms'],
                    'image' => $imagePath,
                ]);
            }
        }

        // 3. Handle Days
        if ($request->has('days')) {
            foreach ($request->days as $key => $dayData) {
                $itineraryDay = $itinerary->days()->create([
                    'day_number' => $key + 1,
                    'date' => $dayData['date'],
                    'service_description' => $dayData['service'],
                    // FIXED: Use the per-day vehicle_type from form,
                    // fallback to global transportation if empty
                    'vehicle_type' => $dayData['vehicle_type'] ?? $request->transportation,
                    'destination_title' => $dayData['destination_title'],
                    'description' => $dayData['description'],
                ]);

                // Handle Multiple Photos per Day
                if (isset($dayData['photos'])) {
                    foreach ($dayData['photos'] as $photo) {
                        $path = $photo->store('itinerary_photos', 'public');
                        $itineraryDay->photos()->create(['photo_path' => $path]);
                    }
                }
            }
        }

        return redirect('/itinerary/generate/'.$itinerary->id);
    }

    public function generatePdf($id)
    {
        // 1. Eager load everything needed for the design
        $itinerary = Itinerary::with(['days.photos', 'hotels'])->findOrFail($id);

        // 2. Calculate duration (Matching the logic used in the Blade template)
        $daysCount = $itinerary->days->count();
        $nightsCount = $daysCount > 0 ? $daysCount - 1 : 0;

        $data = [
            'itinerary' => $itinerary,
            'duration_nights' => $nightsCount,
            'duration_days' => $daysCount,
            'public_path' => public_path(),
        ];

        // 3. Load the View and set PDF options
        $pdf = PDF::loadView('itinerary.template', $data)
            ->setPaper('A4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'sans-serif',
            ]);

        // 4. Construct the filename as requested
        // Format: 3 Nights 4 Days Travel itinerary by Brand Name for Client Name ITN-12345.pdf
        $durationText = "{$nightsCount} Nights {$daysCount} Days";
        $rawFileName = "{$durationText} Travel itinerary by {$itinerary->brand_name} for {$itinerary->client_name} {$itinerary->itinerary_number}.pdf";

        // 5. Clean the filename (Remove special characters that break downloads)
        $cleanFileName = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '-', $rawFileName);

        // 6. Return the download
        return $pdf->download($cleanFileName);
    }

    public function index()
    {
        $itineraries = Itinerary::orderBy('created_at', 'desc')->get();

        return view('itinerary.index', compact('itineraries'));
    }

    public function edit($id)
    {
        $itinerary = Itinerary::with(['days', 'hotels'])->findOrFail($id);

        return view('itinerary.edit', compact('itinerary'));
    }

    public function update(Request $request, $id)
    {
        $itinerary = Itinerary::findOrFail($id);

        // 1. Update main details
        $itinerary->update($request->only([
            'client_name', 'brand_name', 'start_date', 'end_date',
            'pax', 'pricing', 'transportation', 'cancellation_policy', 'additional_expenses',
        ]));

        // 2. Simple way: Delete old days/hotels and recreate (or update existing)
        $itinerary->hotels()->delete();
        foreach ($request->hotels as $hotel) {
            $itinerary->hotels()->create([
                'night_order' => $hotel['night_order'],
                'destination_name' => $hotel['destination'],
                'hotel_name' => $hotel['name'],
                'meal_plan' => $hotel['meal_plan'],
                'rooms_count' => $hotel['rooms'],
            ]);
        }

        $itinerary->days()->delete();
        foreach ($request->days as $key => $dayData) {
            $itinerary->days()->create([
                'day_number' => $key + 1,
                'date' => $dayData['date'],
                'service_description' => $dayData['service'],
                'vehicle_type' => $request->transportation,
                'destination_title' => $dayData['destination_title'],
                'description' => $dayData['description'],
            ]);
        }

        return redirect('/itinerary/list')->with('success', 'Itinerary updated successfully!');
    }

    public function destroy($id)
    {
        Itinerary::findOrFail($id)->delete();

        return back()->with('success', 'Deleted successfully');
    }
}
