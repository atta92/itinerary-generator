<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ItineraryController;

Route::get('admin/itinerary/list', [ItineraryController::class, 'index']);
Route::get('admin/itinerary/edit/{id}', [ItineraryController::class, 'edit']);
Route::put('admin/itinerary/update/{id}', [ItineraryController::class, 'update']);
Route::delete('admin/itinerary/delete/{id}', [ItineraryController::class, 'destroy']);

Route::get('/itinerary/generate', [ItineraryController::class, 'generate']);


Route::get('/admin/itinerary/create', [ItineraryController::class, 'create']);
Route::post('/admin/itinerary/store', [ItineraryController::class, 'store']);
Route::get('/itinerary/generate/{id}', [ItineraryController::class, 'generatePdf']);


Route::get('/', function () {
    return view('welcome');
});
