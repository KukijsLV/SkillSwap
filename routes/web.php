<?php

use App\Http\Controllers\ListingController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [ListingController::class, 'index'])->name('listings.index');
Route::get('/dashboard', [ListingController::class, 'index'])->name('dashboard');

// Listing routes
Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');
Route::middleware('auth')->group(function () {
    Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::patch('/listings/{listing}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');
});
Route::get('/listings/search', [ListingController::class, 'search'])->name('listings.search');
Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');

// Authentication routes
require __DIR__.'/auth.php';
