<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Jobs\FetchGoogleJobs;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');




// Define the broad categories to capture "all types" of jobs
// Map your broad UI categories to specific, high-volume search queries
$jobMappings = config('joblisting.mappings');

$timeOffset = 0;

// Loop through the categories
foreach ($jobMappings as $categoryName => $searchQueries) {
    
    // Loop through the specific job titles inside that category
    foreach ($searchQueries as $query) {
        
        // Schedule each specific query, but pass the broad category name to save in the DB
        $scheduleTime = sprintf('02:%02d', $timeOffset); 
        
        // Pass BOTH the search term (for Google) and the category (for your DB)
        Schedule::job(new FetchGoogleJobs($query))->dailyAt($scheduleTime);
        
        $timeOffset += 5; // Stagger API calls by 5 minutes to prevent rate limiting
    }
}

   
