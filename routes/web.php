<?php

use App\Http\Controllers\ListingController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\TextController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [ListingController::class, 'index'])->name('listings.index');
Route::get('/dashboard', [ListingController::class, 'index'])->name('dashboard');

// Listing routes
Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');
Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create');
Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
Route::get('/listings/search', [ListingController::class, 'search'])->name('listings.search');
Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');
Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->name('listings.edit');
Route::patch('/listings/{listing}', [ListingController::class, 'update'])->name('listings.update');
Route::delete('/listings/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');

// Message routes
Route::post('/listings/{listing}/messages', [MessageController::class, 'store'])->name('messages.store');
Route::get('/messages/conversations', [MessageController::class, 'conversations'])->name('messages.conversations');
Route::get('/listings/{listing}/messages/{otherUserId}', [MessageController::class, 'thread'])->name('messages.thread');
Route::patch('/messages/{message}/read', [MessageController::class, 'markAsRead'])->name('messages.read');
Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

// Text routes
Route::get('/texts', [TextController::class, 'index'])->name('texts.index');
Route::get('/texts/create', [TextController::class, 'create'])->name('texts.create');
Route::post('/texts', [TextController::class, 'store'])->name('texts.store');
Route::get('/texts/{text}/edit', [TextController::class, 'edit'])->name('texts.edit');
Route::patch('/texts/{text}', [TextController::class, 'update'])->name('texts.update');
Route::delete('/texts/{text}', [TextController::class, 'destroy'])->name('texts.destroy');
