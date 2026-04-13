<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BotAndRateLimitTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_blocks_suspicious_user_agents(): void
    {
        $payload = [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'phone' => '1234567890',
            'department' => 'Computer Engineering',
            'course' => 'B.E.',
            'consent' => true,
        ];

        // Testing with "node" user agent which was in the attack logs
        $response = $this->withHeaders(['User-Agent' => 'node'])
            ->postJson('/api/enquiries', $payload);

        $response->assertStatus(403)
            ->assertJson(['message' => 'Access denied: Suspicious user agent detected.']);
    }

    #[Test]
    public function it_forces_json_response_even_without_accept_header(): void
    {
        // Even if we don't send Accept: application/json, it should return JSON (not redirect)
        // We'll trigger a validation error (empty payload)
        $response = $this->post('/api/enquiries', []);

        $response->assertStatus(422)
            ->assertHeader('Content-Type', 'application/json');
    }

    #[Test]
    public function it_throttles_enquiry_submissions(): void
    {
        // The limit is 2 per minute.
        // First request
        $this->postJson('/api/enquiries', $this->validPayload())->assertStatus(201);

        // Second request
        $this->postJson('/api/enquiries', $this->validPayload())->assertStatus(201);

        // Third request - should be throttled
        $response = $this->postJson('/api/enquiries', $this->validPayload());

        $response->assertStatus(429)
            ->assertJson(['message' => 'Too many enquiry attempts. Please wait a moment before trying again.']);
    }

    private function validPayload(): array
    {
        return [
            'name' => 'Rahul Sharma',
            'email' => 'rahul@example.com',
            'phone' => '9876543210',
            'state' => 'Maharashtra',
            'city' => 'Vasai',
            'department' => 'Computer Engineering',
            'course' => 'B.E.',
            'specialization' => 'General',
            'consent' => true,
        ];
    }
}
