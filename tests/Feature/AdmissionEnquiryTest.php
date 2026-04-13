<?php

namespace Tests\Feature;

use App\Models\AdmissionEnquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AdmissionEnquiryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
    }

    /** @return array<string, mixed> */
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

    #[Test]
    public function it_stores_a_valid_enquiry_and_returns_201(): void
    {
        $response = $this->postJson('/api/enquiries', $this->validPayload());

        $response->assertStatus(201)
            ->assertJsonFragment(['message' => 'Enquiry submitted successfully.'])
            ->assertJsonStructure(['message', 'id']);

        $this->assertDatabaseHas('admission_enquiries', [
            'email' => 'rahul@example.com',
            'phone' => '+919876543210',
            'department' => 'Computer Engineering',
            'course' => 'B.E.',
            'consent' => true,
            'is_read' => false,
        ]);
    }

    #[Test]
    public function it_prepends_country_code_to_phone(): void
    {
        $this->postJson('/api/enquiries', $this->validPayload());

        $enquiry = AdmissionEnquiry::first();
        $this->assertSame('+919876543210', $enquiry->phone);
    }

    #[Test]
    public function it_rejects_missing_required_fields(): void
    {
        $response = $this->postJson('/api/enquiries', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'phone', 'department', 'course', 'consent']);
    }

    #[Test]
    public function it_rejects_an_invalid_email(): void
    {
        $payload = array_merge($this->validPayload(), ['email' => 'not-an-email']);

        $this->postJson('/api/enquiries', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    #[Test]
    public function it_rejects_a_phone_number_with_fewer_than_10_digits(): void
    {
        $payload = array_merge($this->validPayload(), ['phone' => '98765']);

        $this->postJson('/api/enquiries', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['phone']);
    }

    #[Test]
    public function it_rejects_a_phone_number_with_more_than_10_digits(): void
    {
        $payload = array_merge($this->validPayload(), ['phone' => '98765432101234']);

        $this->postJson('/api/enquiries', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['phone']);
    }

    #[Test]
    public function it_rejects_a_phone_number_containing_letters(): void
    {
        $payload = array_merge($this->validPayload(), ['phone' => 'abcdefghij']);

        $this->postJson('/api/enquiries', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['phone']);
    }

    #[Test]
    public function it_rejects_consent_set_to_false(): void
    {
        $payload = array_merge($this->validPayload(), ['consent' => false]);

        $this->postJson('/api/enquiries', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['consent']);
    }

    #[Test]
    public function it_rejects_an_invalid_department(): void
    {
        $payload = array_merge($this->validPayload(), ['department' => 'Astronomy']);

        $this->postJson('/api/enquiries', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['department']);
    }

    #[Test]
    public function it_accepts_frontend_department_alias_values(): void
    {
        $legacyFrontendDepartments = [
            'Computer Science & Engineering (Data Science)',
            'Artificial Intelligence & Data Science',
            'Electronics & Telecommunication Engineering',
            'Master of Management Studies (MBA)',
        ];

        foreach ($legacyFrontendDepartments as $department) {
            $payload = array_merge($this->validPayload(), [
                'department' => $department,
                'email' => strtolower(str_replace([' ', '&', '(', ')'], ['', '', '', ''], $department)).'@example.com',
            ]);

            $this->postJson('/api/enquiries', $payload)->assertStatus(201);
            $this->assertDatabaseHas('admission_enquiries', ['department' => $department]);
        }
    }

    #[Test]
    public function it_rejects_an_invalid_course(): void
    {
        $payload = array_merge($this->validPayload(), ['course' => 'Ph.D.']);

        $this->postJson('/api/enquiries', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['course']);
    }

    #[Test]
    public function it_allows_optional_fields_to_be_omitted(): void
    {
        $payload = $this->validPayload();
        unset($payload['state'], $payload['city'], $payload['specialization']);

        $this->postJson('/api/enquiries', $payload)
            ->assertStatus(201);

        $this->assertDatabaseHas('admission_enquiries', [
            'state' => null,
            'city' => null,
            'specialization' => null,
        ]);
    }

    #[Test]
    public function it_returns_a_paginated_list_of_enquiries(): void
    {
        AdmissionEnquiry::factory()->count(3)->create();

        $this->actingAs(User::factory()->create())
            ->getJson('/api/enquiries')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    ['id', 'name', 'email', 'phone', 'department', 'course', 'created_at'],
                ],
                'current_page',
                'total',
            ]);
    }
}
