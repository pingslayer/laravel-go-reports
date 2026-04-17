<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JsonReportController;

Route::get('/', function () {
    return view('welcome');
});

/**
 * Reporting Engine JSON Export Examples
 */
Route::prefix('reports')->group(function () {
    // Basic Data Dump
    Route::get('/basic', [JsonReportController::class, 'basicReport']);

    // Financial Filtering (e.g. ?status=completed&min_amount=100)
    Route::get('/filtered', [JsonReportController::class, 'filteredReport']);

    // Search (e.g. ?term=john)
    Route::get('/search', [JsonReportController::class, 'searchReport']);
});
