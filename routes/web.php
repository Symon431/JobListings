<?php

use App\Models\JobListing;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// All Listings
Route::get('/Listings', function () {
    return view('Listings', [
        'heading' => 'Job Listings',
        'listings' => JobListing::all(),
    ]);
});

Route::get('/Listings/{id}', function ($id) {
    return view('Listing', [
        'listing' => JobListing::find($id),
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
