<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use App\Jobs\FetchGoogleJobs;
use App\Models\JobListing;
use App\Services\JobListingService;
use Inertia\Inertia;
class JobListingController extends Controller
{
    protected JobListingService $jobListingService;

    public function __construct(JobListingService $jobListingService)
    {
        $this->jobListingService = $jobListingService;
    }

    public function show(JobListing $jobListing)
    {
        return Inertia::render('JobListings/Show', [
            'job' => $jobListing,
        ]);
    }

    // 1. Fetch instantly from local MySQL database for the Vue frontend
    public function fetchJobs(Request $request)
    {
        $searchTerm = $request->input('query', 'Full Stack Developer');
        $perPage = (int) $request->input('per_page', 12);
        $page = (int) $request->input('page', 1);

        //$this->jobListingService->scrapeAndSyncJobs($searchTerm, 3);

        $paginatedJobs = $this->jobListingService->getPaginatedJobListings($searchTerm, $perPage, $page);

        return response()->json([
            'success' => true,
            'jobs' => $paginatedJobs->items(),
            'pagination' => [
                'current_page' => $paginatedJobs->currentPage(),
                'last_page' => $paginatedJobs->lastPage(),
                'per_page' => $paginatedJobs->perPage(),
                'total' => $paginatedJobs->total(),
            ],
        ]);
    }

    // 2. Dispatch a manual sync request to the background queue  
    public function dispatchSync(Request $request)
    {
        dd("hello");
        $jobMappings = config('joblisting.mappings'); // Load the category-query mappings from config
        $jobsToDispatch = [];

        // Compile all individual search instances into an array
        foreach ($jobMappings as $categoryName => $searchQueries) {
            foreach ($searchQueries as $query) {
                $jobsToDispatch[] = new FetchGoogleJobs($query);
            }
        } 
        // Debugging: Check the array of jobs to be dispatched
        // Dispatch everything together as a safe background batch process
        $batch = Bus::batch($jobsToDispatch)
            ->name('Manual Global Job Scrape')
            ->dispatch();

        return response()->json([
            'success' => true,
            'message' => 'Successfully started syncing ' . count($jobsToDispatch) . ' job subcategories in the background.',
            'batch_id' => $batch->id // You can use this ID to track progress on your Vue dashboard
        ]);
    
    }
    
}
