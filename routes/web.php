<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;



// Halaman Utama / Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Pengelolaan Trip (CRUD)
Route::prefix('trips')->name('trips.')->group(function () {
    Route::get('/', [TripController::class, 'index'])->name('index');
    Route::get('/create', [TripController::class, 'create'])->name('create');
    Route::post('/', [TripController::class, 'store'])->name('store');
    Route::get('/{id}', [TripController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [TripController::class, 'edit'])->name('edit');
    Route::put('/{id}', [TripController::class, 'update'])->name('update');
    Route::delete('/{id}', [TripController::class, 'destroy'])->name('destroy');
});
