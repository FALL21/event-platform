<?php

use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\EventController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Routes protégées par authentification
Route::middleware('auth:sanctum')->group(function () {
    // Route pour ingérer les événements
    Route::post('/events', [EventController::class, 'store']);
    
    // Route pour récupérer les statistiques
    Route::get('/analytics/summary', [AnalyticsController::class, 'summary']);
}); 