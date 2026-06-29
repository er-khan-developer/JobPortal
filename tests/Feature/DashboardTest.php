<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_visit_the_dashboard()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('dashboard'));
        $response->assertOk();
    }

    public function test_job_listing_show_page_is_available()
    {
        $jobListing = JobListing::create([
            'job_id' => 'demo-job-1',
            'category' => 'Engineering',
            'title' => 'Senior Vue Engineer',
            'company_name' => 'Acme Labs',
            'location' => 'Remote',
            'salary' => '$140k - $180k',
            'schedule_type' => 'Full-time',
            'description' => 'Build the next generation of product experiences.',
            'source_board' => 'Google Jobs',
            'apply_options' => [
                ['title' => 'Apply Now', 'link' => 'https://example.com/apply'],
            ],
            'thumbnail' => null,
            'posted_at_text' => '2 days ago',
        ]);

        $response = $this->get(route('jobs.show', $jobListing));

        $response->assertOk();
    }
}
