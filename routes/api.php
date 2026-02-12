<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\TripController;
use Illuminate\Support\Facades\Route;

Route::get('/trip', [TripController::class, 'index']);
Route::post('/trip', [TripController::class, 'store']);
Route::get('/trip/{id}', [TripController::class, 'show']);

// note : preferebly trips but the requirement says trip
