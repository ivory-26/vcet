<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FacilitiesSeededContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_counselling_cell_has_all_five_process_entries(): void
    {
        $this->seed(\Database\Seeders\FacilitiesPageContentSeeder::class);

        $response = $this->getJson('/api/pages/facilities/counselling-cell')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.slug', 'counselling-cell')
            ->assertJsonCount(5, 'data.mentors')
            ->assertJsonPath(
                'data.mentors.0.description',
                'During the orientation programme, first year and direct second year students are introduced to the mentoring system.'
            )
            ->assertJsonPath(
                'data.mentors.1.description',
                'Parents of newly admitted students are also oriented about the mentoring system.'
            )
            ->assertJsonPath(
                'data.mentors.2.description',
                'Each mentor is assigned approximately 15-20 students.'
            )
            ->assertJsonPath(
                'data.mentors.3.description',
                'The mentor continues guiding the students until their graduation.'
            )
            ->assertJsonPath(
                'data.mentors.4.description',
                'The mentor maintains a record book for each student.'
            );

        $this->assertNotNull($response->json('data.mentors'));
    }
}
