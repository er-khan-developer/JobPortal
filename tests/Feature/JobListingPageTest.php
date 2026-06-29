<?php

namespace Tests\Feature;

use Tests\TestCase;

class JobListingPageTest extends TestCase
{
    public function test_job_listing_index_page_renders(): void
    {
        $response = $this->get('/jobs');

        $response->assertStatus(200);
        $response->assertSee('Browse available roles');
    }
}
