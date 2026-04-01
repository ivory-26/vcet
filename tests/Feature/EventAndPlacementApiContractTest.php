<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Placement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class EventAndPlacementApiContractTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        File::ensureDirectoryExists(public_path('images'));
        File::ensureDirectoryExists(public_path('pdfs'));

        foreach ([
            'brochure.pdf',
            'doc.pdf',
            'draft.pdf',
            'secret.pdf',
            'new.pdf',
            'banner.png',
            'legacy-banner-no-write.png',
        ] as $fileName) {
            $pdfPath = public_path('pdfs'.DIRECTORY_SEPARATOR.$fileName);
            $imagePath = public_path('images'.DIRECTORY_SEPARATOR.$fileName);

            if (File::exists($pdfPath)) {
                File::delete($pdfPath);
            }

            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super']);
    }

    /** @return array<string, mixed> */
    private function eventPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Campus Hiring Connect',
            'organizer' => 'Training and Placement Cell',
            'description' => 'Meet recruiters and alumni mentors.',
            'date' => now()->addDays(7)->toDateString(),
            'time' => '10:00',
            'venue' => 'Seminar Hall',
            'category' => 'Technical',
            'status' => 'Upcoming',
            'is_featured' => false,
            'is_active' => true,
            'expiry_date' => now()->addDays(7)->toDateString(),
            'expiry_time' => '23:59',
        ], $overrides);
    }

    /** @return array<string, mixed> */
    private function placementPayload(array $overrides = []): array
    {
        return array_merge([
            'company' => 'Tata Consultancy Services',
            'package_lpa' => 7.5,
            'student_count' => 42,
            'year' => 2026,
            'is_active' => true,
        ], $overrides);
    }

    #[Test]
    public function public_events_endpoint_only_returns_active_non_cancelled_non_expired_events(): void
    {
        Event::query()->create($this->eventPayload(['title' => 'Visible Event', 'is_featured' => true]));
        Event::query()->create($this->eventPayload(['title' => 'Inactive Event', 'is_active' => false]));
        Event::query()->create($this->eventPayload(['title' => 'Cancelled Event', 'status' => 'Cancelled']));
        Event::query()->create($this->eventPayload([
            'title' => 'Expired Event',
            'date' => now()->subDays(2)->toDateString(),
            'expiry_date' => now()->subDay()->toDateString(),
            'expiry_time' => '08:00',
        ]));

        $response = $this->getJson('/api/events');

        $response->assertOk()
            ->assertJsonPath('success', true);

        $titles = array_column($response->json('data'), 'title');

        $this->assertSame(['Visible Event'], $titles);
    }

    #[Test]
    public function events_all_endpoint_returns_the_raw_paginator_shape_expected_by_the_admin_client(): void
    {
        $admin = $this->admin();
        Event::query()->create($this->eventPayload());

        $this->actingAs($admin)
            ->getJson('/api/events/all')
            ->assertOk()
            ->assertJsonStructure([
                'data',
                'current_page',
                'last_page',
                'per_page',
                'total',
            ])
            ->assertJsonMissingPath('meta');
    }

    #[Test]
    public function placements_all_endpoint_returns_the_raw_paginator_shape_expected_by_the_admin_client(): void
    {
        $admin = $this->admin();
        Placement::query()->create($this->placementPayload());

        $this->actingAs($admin)
            ->getJson('/api/placements/all')
            ->assertOk()
            ->assertJsonStructure([
                'data',
                'current_page',
                'last_page',
                'per_page',
                'total',
            ])
            ->assertJsonMissingPath('meta');
    }

    #[Test]
    public function store_event_with_image_stores_content_in_db_and_exposes_image_url(): void
    {
        $admin = $this->admin();
        $file = UploadedFile::fake()->create('banner.jpg', 50, 'image/jpeg');

        $response = $this->actingAs($admin)
            ->postJson('/api/events', array_merge($this->eventPayload(), ['image' => $file]));

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.has_image', true)
            ->assertJsonStructure(['data' => ['image_url']]);

        $event = Event::find($response->json('data.id'));
        $this->assertNull($event->image_content);
        $this->assertNotNull($event->image_name);
        $this->assertNotNull($event->image_mime_type);
        $this->assertNotNull($event->image_size);
        $this->assertSame('/images/'.rawurlencode($event->image_name), $event->image_url);
        $this->assertFileExists(public_path('images'.DIRECTORY_SEPARATOR.$event->image_name));
    }

    #[Test]
    public function store_event_with_pdf_stores_content_in_db_and_exposes_pdf_url(): void
    {
        $admin = $this->admin();
        $file = UploadedFile::fake()->create('brochure.pdf', 512, 'application/pdf');

        $response = $this->actingAs($admin)
            ->postJson('/api/events', array_merge($this->eventPayload(), ['attachment' => $file]));

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.has_pdf', true)
            ->assertJsonStructure(['data' => ['pdf_url']]);

        $event = Event::find($response->json('data.id'));
        $this->assertNull($event->pdf_content);
        $this->assertSame('brochure.pdf', $event->pdf_name);
        $this->assertSame('/pdfs/brochure.pdf', $event->pdf_url);
        $this->assertFileExists(public_path('pdfs'.DIRECTORY_SEPARATOR.$event->pdf_name));
    }

    #[Test]
    public function store_event_with_external_link_stores_and_returns_it(): void
    {
        $admin = $this->admin();
        $link = 'https://example.com/register';

        $response = $this->actingAs($admin)
            ->postJson('/api/events', array_merge($this->eventPayload(), ['external_link' => $link]));

        $response->assertCreated()
            ->assertJsonPath('data.external_link', $link);

        $this->assertDatabaseHas('events', ['external_link' => $link]);
    }

    #[Test]
    public function public_image_endpoint_streams_image_for_active_event(): void
    {
        $file = UploadedFile::fake()->create('banner.png', 50, 'image/png');
        $compressed = gzencode($file->get(), 6);

        $legacyImageName = 'legacy-banner-no-write.png';
        $legacyImagePath = public_path('images'.DIRECTORY_SEPARATOR.$legacyImageName);
        if (File::exists($legacyImagePath)) {
            File::delete($legacyImagePath);
        }

        $event = Event::query()->create(array_merge($this->eventPayload(), [
            'image_name' => $legacyImageName,
            'image_mime_type' => 'image/png',
            'image_size' => $file->getSize(),
            'image_content' => base64_encode($compressed),
        ]));

        $this->getJson("/api/events/{$event->id}/image")
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->assertFileDoesNotExist($legacyImagePath);
    }

    #[Test]
    public function public_image_endpoint_returns_404_for_inactive_event(): void
    {
        $file = UploadedFile::fake()->create('banner.jpg', 50, 'image/jpeg');
        $compressed = gzencode($file->get(), 6);

        $event = Event::query()->create(array_merge($this->eventPayload(['is_active' => false]), [
            'image_name' => 'banner.jpg',
            'image_mime_type' => 'image/jpeg',
            'image_size' => $file->getSize(),
            'image_content' => base64_encode($compressed),
        ]));

        $this->getJson("/api/events/{$event->id}/image")
            ->assertNotFound();
    }

    #[Test]
    public function public_attachment_endpoint_streams_pdf_for_active_event(): void
    {
        $file = UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf');
        $compressed = gzencode($file->get(), 9);

        $event = Event::query()->create(array_merge($this->eventPayload(), [
            'pdf_name' => 'doc.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => $file->getSize(),
            'pdf_content' => base64_encode($compressed),
        ]));

        $this->get("/api/events/{$event->id}/attachment")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->assertFileDoesNotExist(public_path('pdfs'.DIRECTORY_SEPARATOR.'doc.pdf'));
    }

    #[Test]
    public function public_attachment_endpoint_returns_404_for_inactive_event(): void
    {
        $file = UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf');
        $compressed = gzencode($file->get(), 9);

        $event = Event::query()->create(array_merge($this->eventPayload(['is_active' => false]), [
            'pdf_name' => 'doc.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => $file->getSize(),
            'pdf_content' => base64_encode($compressed),
        ]));

        $this->get("/api/events/{$event->id}/attachment")
            ->assertNotFound();
    }

    #[Test]
    public function admin_attachment_preview_streams_pdf_for_inactive_event(): void
    {
        $admin = $this->admin();
        $file = UploadedFile::fake()->create('draft.pdf', 100, 'application/pdf');
        $compressed = gzencode($file->get(), 9);

        $event = Event::query()->create(array_merge($this->eventPayload(['is_active' => false]), [
            'pdf_name' => 'draft.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => $file->getSize(),
            'pdf_content' => base64_encode($compressed),
        ]));

        $this->actingAs($admin)
            ->get("/api/events/{$event->id}/attachment-preview")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    #[Test]
    public function event_api_response_hides_raw_file_content_from_json(): void
    {
        $admin = $this->admin();
        $file = UploadedFile::fake()->create('secret.pdf', 50, 'application/pdf');
        $compressed = gzencode($file->get(), 9);

        $event = Event::query()->create(array_merge($this->eventPayload(), [
            'pdf_name' => 'secret.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => $file->getSize(),
            'pdf_content' => base64_encode($compressed),
        ]));

        $this->actingAs($admin)
            ->getJson("/api/events/{$event->id}")
            ->assertOk()
            ->assertJsonMissingPath('data.pdf_content')
            ->assertJsonMissingPath('data.image_content')
            ->assertJsonPath('data.has_pdf', true)
            ->assertJsonStructure(['data' => ['pdf_url']]);
    }

    #[Test]
    public function update_event_replaces_pdf_with_new_upload(): void
    {
        $admin = $this->admin();
        $original = UploadedFile::fake()->create('old.pdf', 50, 'application/pdf');
        $originalCompressed = gzencode($original->get(), 9);

        $event = Event::query()->create(array_merge($this->eventPayload(), [
            'pdf_name' => 'old.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => $original->getSize(),
            'pdf_content' => base64_encode($originalCompressed),
        ]));

        $newFile = UploadedFile::fake()->create('new.pdf', 80, 'application/pdf');

        $this->actingAs($admin)
            ->postJson("/api/events/{$event->id}", [
                '_method' => 'PATCH',
                'attachment' => $newFile,
            ])
            ->assertOk()
            ->assertJsonPath('data.pdf_name', 'new.pdf');

        $this->assertDatabaseHas('events', ['id' => $event->id, 'pdf_name' => 'new.pdf']);
    }

    #[Test]
    public function external_link_is_returned_in_public_events_index(): void
    {
        $link = 'https://register.example.com';
        Event::query()->create($this->eventPayload(['external_link' => $link]));

        $response = $this->getJson('/api/events');
        $response->assertOk();

        $externalLinks = array_column($response->json('data'), 'external_link');
        $this->assertContains($link, $externalLinks);
    }
}
