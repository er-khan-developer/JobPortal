<?php

namespace App\Services;

use App\Models\JobListing;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class JobListingService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.serpapi.base_url') ?? env('SERPAPI_BASE_URL', 'https://serpapi.com/search.json');
        $this->apiKey = config('services.serpapi.key') ?? env('SERPAPI_KEY');
    }

    /**
     * Fetch jobs from SerpApi and sync them directly to MySQL.
     */
    public function scrapeAndSyncJobs(string $searchQuery, int $pageLimit = 3): void
    {
        $nextPageToken = null;
        $currentPage = 0;

        do {
            $params = [
                'engine' => 'google_jobs',
                'q' => $searchQuery,
                'hl' => 'en',
                'location' => 'India',
                'google_domain' => 'google.co.in',
                'gl' => 'in',
                'chips' => 'date_posted:3days', // Fetch fresh daily listings
                'api_key' => $this->apiKey,
                'num' => 100, // Max results per page
            ];

            if ($nextPageToken) {
                $params['next_page_token'] = $nextPageToken;
            }

            try {
                $response = Http::get($this->baseUrl, $params);
                if (!$response->successful()) {
                    Log::error("SerpApi error: Status code " . $response->status());
                    break;
                }

                $data = $response->json();
                $jobs = $data['jobs_results'] ?? [];

                if (empty($jobs)) {
                    break;
                }

                $this->storeJobsInDatabase($jobs, $searchQuery);

                // Check for the next page token
                $nextPageToken = $data['serpapi_pagination']['next_page_token'] ?? null;
                $currentPage++;

            } catch (\Exception $e) {
                Log::error("SerpApi Connection failed: " . $e->getMessage());
                break;
            }

        } while ($nextPageToken && $currentPage < $pageLimit);
    }

    public function getPaginatedJobListings(string $searchTerm, int $perPage, int $page): LengthAwarePaginator
    {
        $query = JobListing::query()->select([
            'id',
            'job_id',
            'category',
            'title',
            'company_name',
            'location',
            'salary',
            'schedule_type',
            'description',
            'source_board',
            'apply_options',
            'thumbnail',
            'posted_at_text',
        ]);

        if ($searchTerm) {
            $query->where('title', 'like', '%' . $searchTerm . '%')
                ->orWhere('company_name', 'like', '%' . $searchTerm . '%');
        }

        return $query->latest()->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * Process array and perform mass Upsert to MySQL.
     */
    protected function storeJobsInDatabase(array $jobs, string $category): void
    {
       // Debugging: Check the structure of the jobs array
        foreach ($jobs as $job) {
            JobListing::updateOrCreate(
                ['job_id' => $job['job_id']], // Unique check
                [
                    'category'      => $category, // Tag the job with the category
                    'title'         => $job['title'],
                    'company_name'  => $job['company_name'] ?? null,
                    'location'      => $job['location'] ?? null,
                    'description'   => $job['description'] ?? null,

                    // Safely extract nested SerpApi data
                    'salary'        => $job['detected_extensions']['salary'] ?? null,
                    'schedule_type' => $job['detected_extensions']['schedule_type'] ?? null,
                    'posted_at_text'=> $job['detected_extensions']['posted_at'] ?? null,
                    'source_board'  => $job['via'] ?? null,
                    'thumbnail'     => $job['thumbnail'] ?? null,

                    // Save the entire array! Laravel handles the JSON conversion.
                    'apply_options' => $job['apply_options'] ?? null,
                ]
            );
        }
    }

}