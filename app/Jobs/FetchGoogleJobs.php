<?php

namespace App\Jobs;

use App\Services\JobListingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Bus\Batchable; // 1. Import the Batchable trait here

class FetchGoogleJobs implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable; // 2. Use the Batchable trait

    public string $searchQuery;  // search data by category
  
    /**
     * Create a new job instance.
     */
    public function __construct(string $searchQuery)
    {
        $this->searchQuery = $searchQuery;
    }
    /**
     * Execute the job.
     */
    public function handle(JobListingService $listingService): void
    {   
        // Pass BOTH parameters down into your JobListingService execution method
        $listingService->scrapeAndSyncJobs($this->searchQuery, 3);
    }
}