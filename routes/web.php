<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/dashboard', 'Dashboard')->name('dashboard');




use App\Http\Controllers\JobListingController;


// Endpoint to fetch jobs from the database
Route::get('/jobs', [JobListingController::class, 'fetchJobs']);
Route::get('/jobs/{jobListing}', [JobListingController::class, 'show'])->name('jobs.show');

// Endpoint to manually trigger a background scrape queue job
Route::get('/jobs/sync', [JobListingController::class, 'dispatchSync']);

