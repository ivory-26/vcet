<?php

namespace Tests\Feature;

use App\Models\Notice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class NoticeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        File::ensureDirectoryExists(public_path('images'));
        File::ensureDirectoryExists(public_path('pdfs'));

        foreach ([
            'notice.pdf',
            'uploaded-notice.pdf',
            'updated.pdf',
            'existing.pdf',
        ] as $fileName) {
            $path = public_path('pdfs'.DIRECTORY_SEPARATOR.$fileName);

            if (File::exists($path)) {
                File::delete($path);
            }
        }
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super']);
    }

    private function userId(User $user): int
    {
        return (int) $user->getKey();
    }

    /** @return array<string, mixed> */
    private function validPayload(): array
    {
        return [
            'title' => 'Important Campus Notice',
            'body' => 'Classes are suspended tomorrow due to a college event.',
            'type' => 'info',
        ];
    }

    private function fakePdf(
        string $filename = 'notice.pdf',
        string $content = "%PDF-1.4\nVCET Notice PDF\n%%EOF",
    ): UploadedFile {
        return UploadedFile::fake()->createWithContent($filename, $content);
    }

    // -------------------------------------------------------------------------
    // Public index
    // -------------------------------------------------------------------------

    #[Test]
    public function it_returns_only_active_non_expired_notices_for_public(): void
    {
        Notice::factory()->create(['title' => 'Active Notice', 'is_active' => true, 'deactivates_at' => null]);
        Notice::factory()->create(['title' => 'Inactive Notice', 'is_active' => false]);
        Notice::factory()->create([
            'title' => 'Expired Notice',
            'is_active' => true,
            'deactivates_at' => now()->subHour(),
        ]);
        Notice::factory()->create([
            'title' => 'Scheduled Future',
            'is_active' => true,
            'deactivates_at' => now()->addDay(),
        ]);

        $response = $this->getJson('/api/notices');

        $response->assertStatus(200);
        $data = $response->json();

        $titles = array_column($data, 'title');
        $this->assertContains('Active Notice', $titles);
        $this->assertContains('Scheduled Future', $titles);
        $this->assertNotContains('Inactive Notice', $titles);
        $this->assertNotContains('Expired Notice', $titles);
    }

    // -------------------------------------------------------------------------
    // Admin — store
    // -------------------------------------------------------------------------

    #[Test]
    public function admin_can_create_a_notice(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->postJson('/api/notices', $this->validPayload());

        $response->assertStatus(201)
            ->assertJsonFragment(['message' => 'Notice created successfully.'])
            ->assertJsonPath('notice.title', 'Important Campus Notice')
            ->assertJsonPath('notice.type', 'info')
            ->assertJsonPath('notice.is_active', true);

        $this->assertDatabaseHas('notices', [
            'title' => 'Important Campus Notice',
            'added_by' => $this->userId($admin),
        ]);
    }

    #[Test]
    public function store_defaults_type_to_general_when_not_provided(): void
    {
        $admin = $this->admin();

        $payload = $this->validPayload();
        unset($payload['type']);

        $this->actingAs($admin)
            ->postJson('/api/notices', $payload)
            ->assertStatus(201)
            ->assertJsonPath('notice.type', 'general');
    }

    #[Test]
    public function store_validates_required_fields(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/api/notices', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    #[Test]
    public function admin_can_create_a_notice_without_a_body(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->postJson('/api/notices', [
            'title' => 'Notice Without Body',
            'type' => 'general',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('notice.title', 'Notice Without Body')
            ->assertJsonPath('notice.body', null);

        $this->assertDatabaseHas('notices', [
            'title' => 'Notice Without Body',
            'body' => null,
            'added_by' => $this->userId($admin),
        ]);
    }

    #[Test]
    public function store_validates_type_enum(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/api/notices', [
                ...$this->validPayload(),
                'type' => 'invalid_type',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['type']);
    }

    #[Test]
    public function store_validates_link_url_format(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/api/notices', [
                ...$this->validPayload(),
                'link_url' => 'not-a-url',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['link_url']);
    }

    #[Test]
    public function store_validates_deactivates_at_must_be_future(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/api/notices', [
                ...$this->validPayload(),
                'deactivates_at' => now()->subDay()->toISOString(),
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['deactivates_at']);
    }

    #[Test]
    public function store_requires_authentication(): void
    {
        $this->postJson('/api/notices', $this->validPayload())
            ->assertStatus(401);
    }

    #[Test]
    public function admin_can_create_a_notice_with_a_pdf_attachment(): void
    {
        $admin = $this->admin();
        $pdfContent = "%PDF-1.4\nVCET Notice PDF\n%%EOF";
        $file = $this->fakePdf('notice.pdf', $pdfContent);

        $response = $this->actingAs($admin)->post('/api/notices', [
            ...$this->validPayload(),
            'pdf' => $file,
        ], ['Accept' => 'application/json']);

        $response->assertStatus(201)
            ->assertJsonPath('notice.has_pdf', true)
            ->assertJsonPath('notice.pdf_name', 'notice.pdf')
            ->assertJsonPath('notice.pdf_url', '/pdfs/notice.pdf')
            ->assertJsonPath('notice.admin_pdf_url', '/pdfs/notice.pdf');

        $notice = Notice::firstOrFail();
        $this->assertSame('notice.pdf', $notice->pdf_name);
        $this->assertSame(strlen($pdfContent), $notice->pdf_size);
        $this->assertNull($notice->pdf_content);
        $this->assertFileExists(public_path('pdfs'.DIRECTORY_SEPARATOR.$notice->pdf_name));
    }

    #[Test]
    public function uploaded_notice_pdf_can_be_displayed_publicly_and_in_admin_preview(): void
    {
        $admin = $this->admin();
        $pdfContent = "%PDF-1.4\nUPLOADED NOTICE\n%%EOF";
        $file = $this->fakePdf('uploaded-notice.pdf', $pdfContent);

        $response = $this->actingAs($admin)->post('/api/notices', [
            'title' => 'Uploaded PDF Notice',
            'pdf' => $file,
        ], ['Accept' => 'application/json']);

        $response->assertStatus(201)
            ->assertJsonPath('notice.has_pdf', true);

        $noticeId = (int) $response->json('notice.id');

        $this->get("/api/notices/{$noticeId}/pdf")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename="uploaded-notice.pdf"')
            ->assertSee('%PDF-1.4', false)
            ->assertSee('UPLOADED NOTICE', false);

        $this->actingAs($admin)
            ->get("/api/notices/{$noticeId}/pdf-preview", ['Accept' => 'application/json'])
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename="uploaded-notice.pdf"')
            ->assertSee('%PDF-1.4', false)
            ->assertSee('UPLOADED NOTICE', false);
    }

    // -------------------------------------------------------------------------
    // Admin — update
    // -------------------------------------------------------------------------

    #[Test]
    public function admin_can_update_a_notice(): void
    {
        $admin = $this->admin();
        $notice = Notice::factory()->create(['added_by' => $this->userId($admin)]);

        $this->actingAs($admin)
            ->patchJson("/api/notices/{$notice->id}", ['title' => 'Updated Title'])
            ->assertStatus(200)
            ->assertJsonFragment(['message' => 'Notice updated successfully.'])
            ->assertJsonPath('notice.title', 'Updated Title');

        $this->assertDatabaseHas('notices', ['id' => $notice->id, 'title' => 'Updated Title']);
    }

    #[Test]
    public function admin_can_replace_and_remove_a_notice_pdf(): void
    {
        $admin = $this->admin();
        $notice = Notice::factory()->create([
            'added_by' => $this->userId($admin),
            'pdf_name' => 'existing.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => 12,
            'pdf_content' => base64_encode(gzencode("%PDF-1.4\nOLD\n%%EOF", 9)),
        ]);

        $replacement = $this->fakePdf('updated.pdf', "%PDF-1.4\nNEW\n%%EOF");

        $this->actingAs($admin)->post("/api/notices/{$notice->id}", [
            '_method' => 'PATCH',
            'pdf' => $replacement,
        ], ['Accept' => 'application/json'])->assertStatus(200);

        $notice->refresh();
        $this->assertSame('updated.pdf', $notice->pdf_name);

        $this->actingAs($admin)->post("/api/notices/{$notice->id}", [
            '_method' => 'PATCH',
            'remove_pdf' => '1',
        ], ['Accept' => 'application/json'])->assertStatus(200);

        $notice->refresh();
        $this->assertNull($notice->pdf_name);
        $this->assertNull($notice->pdf_content);
    }

    // -------------------------------------------------------------------------
    // Admin — activate / deactivate
    // -------------------------------------------------------------------------

    #[Test]
    public function admin_can_deactivate_a_notice(): void
    {
        $admin = $this->admin();
        $notice = Notice::factory()->create(['added_by' => $this->userId($admin), 'is_active' => true]);

        $this->actingAs($admin)
            ->patchJson("/api/notices/{$notice->id}/deactivate")
            ->assertStatus(200)
            ->assertJsonFragment(['message' => 'Notice deactivated.']);

        $this->assertDatabaseHas('notices', ['id' => $notice->id, 'is_active' => false]);
    }

    #[Test]
    public function admin_can_activate_a_notice(): void
    {
        $admin = $this->admin();
        $notice = Notice::factory()->inactive()->create(['added_by' => $this->userId($admin)]);

        $this->actingAs($admin)
            ->patchJson("/api/notices/{$notice->id}/activate")
            ->assertStatus(200)
            ->assertJsonFragment(['message' => 'Notice activated.']);

        $this->assertDatabaseHas('notices', ['id' => $notice->id, 'is_active' => true]);
    }

    // -------------------------------------------------------------------------
    // Admin — set deactivation schedule
    // -------------------------------------------------------------------------

    #[Test]
    public function admin_can_set_deactivates_at(): void
    {
        $admin = $this->admin();
        $notice = Notice::factory()->create(['added_by' => $this->userId($admin)]);
        $futureDate = now()->addDays(3)->toISOString();

        $this->actingAs($admin)
            ->patchJson("/api/notices/{$notice->id}/deactivates-at", ['deactivates_at' => $futureDate])
            ->assertStatus(200)
            ->assertJsonFragment(['message' => 'Deactivation schedule updated.']);

        $this->assertNotNull($notice->fresh()->deactivates_at);
    }

    #[Test]
    public function admin_can_clear_deactivates_at(): void
    {
        $admin = $this->admin();
        $notice = Notice::factory()->withDeactivation()->create(['added_by' => $this->userId($admin)]);

        $this->actingAs($admin)
            ->patchJson("/api/notices/{$notice->id}/deactivates-at", ['deactivates_at' => null])
            ->assertStatus(200);

        $this->assertNull($notice->fresh()->deactivates_at);
    }

    #[Test]
    public function deactivates_at_must_be_in_future(): void
    {
        $admin = $this->admin();
        $notice = Notice::factory()->create(['added_by' => $this->userId($admin)]);

        $this->actingAs($admin)
            ->patchJson("/api/notices/{$notice->id}/deactivates-at", [
                'deactivates_at' => now()->subHour()->toISOString(),
            ])
            ->assertStatus(422);
    }

    // -------------------------------------------------------------------------
    // Admin — delete & restore
    // -------------------------------------------------------------------------

    #[Test]
    public function admin_can_soft_delete_a_notice(): void
    {
        $admin = $this->admin();
        $notice = Notice::factory()->create(['added_by' => $this->userId($admin)]);

        $this->actingAs($admin)
            ->deleteJson("/api/notices/{$notice->id}")
            ->assertStatus(200)
            ->assertJsonFragment(['message' => 'Notice deleted.']);

        $this->assertSoftDeleted('notices', ['id' => $notice->id]);
    }

    #[Test]
    public function deleted_notice_does_not_appear_in_public_index(): void
    {
        $admin = $this->admin();
        $notice = Notice::factory()->create(['added_by' => $this->userId($admin), 'is_active' => true]);

        $this->actingAs($admin)->deleteJson("/api/notices/{$notice->id}");

        $response = $this->getJson('/api/notices');
        $ids = array_column($response->json(), 'id');
        $this->assertNotContains($notice->id, $ids);
    }

    #[Test]
    public function admin_can_restore_a_soft_deleted_notice(): void
    {
        $admin = $this->admin();
        $notice = Notice::factory()->create(['added_by' => $this->userId($admin)]);
        $notice->delete();

        $this->actingAs($admin)
            ->postJson("/api/notices/{$notice->id}/restore")
            ->assertStatus(200)
            ->assertJsonFragment(['message' => 'Notice restored.']);

        $this->assertDatabaseHas('notices', ['id' => $notice->id, 'deleted_at' => null]);
    }

    // -------------------------------------------------------------------------
    // Admin — all (paginated list)
    // -------------------------------------------------------------------------

    #[Test]
    public function admin_can_list_all_notices_including_deleted(): void
    {
        $admin = $this->admin();
        Notice::factory()->count(3)->create(['added_by' => $this->userId($admin)]);
        $deleted = Notice::factory()->create(['added_by' => $this->userId($admin)]);
        $deleted->delete();

        $response = $this->actingAs($admin)->getJson('/api/notices/all');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [['id', 'title', 'body', 'type', 'is_active', 'added_by', 'created_at']],
                'current_page',
                'total',
            ]);

        $this->assertEquals(4, $response->json('total'));
    }

    #[Test]
    public function all_requires_authentication(): void
    {
        $this->getJson('/api/notices/all')->assertStatus(401);
    }

    #[Test]
    public function public_pdf_endpoint_streams_the_stored_pdf_inline(): void
    {
        $notice = Notice::factory()->create([
            'is_active' => true,
            'pdf_name' => 'exam-timetable.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => 28,
            'pdf_content' => base64_encode(gzencode("%PDF-1.4\nINLINE PDF\n%%EOF", 9)),
        ]);

        $this->get("/api/notices/{$notice->id}/pdf")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename="exam-timetable.pdf"')
            ->assertSee('%PDF-1.4', false);

        $this->assertFileDoesNotExist(public_path('pdfs'.DIRECTORY_SEPARATOR.'exam-timetable.pdf'));
    }

    #[Test]
    public function public_pdf_endpoint_returns_not_found_for_inactive_notices(): void
    {
        $notice = Notice::factory()->inactive()->create([
            'pdf_name' => 'hidden.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => 12,
            'pdf_content' => base64_encode(gzencode("%PDF-1.4\nHIDDEN\n%%EOF", 9)),
        ]);

        $this->get("/api/notices/{$notice->id}/pdf")->assertNotFound();
    }

    #[Test]
    public function admin_can_preview_a_notice_pdf_even_when_inactive(): void
    {
        $admin = $this->admin();
        $notice = Notice::factory()->inactive()->create([
            'added_by' => $this->userId($admin),
            'pdf_name' => 'draft.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => 12,
            'pdf_content' => base64_encode(gzencode("%PDF-1.4\nDRAFT\n%%EOF", 9)),
        ]);

        $this->actingAs($admin)
            ->get("/api/notices/{$notice->id}/pdf-preview", ['Accept' => 'application/json'])
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }
}
