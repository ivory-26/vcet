<?php

namespace Tests\Feature;

use App\Models\AdmissionItem;
use App\Models\AdmissionSection;
use App\Models\User;
use Database\Seeders\AdmissionContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AdmissionContentApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        File::ensureDirectoryExists(public_path('images'));
        File::ensureDirectoryExists(public_path('pdfs'));

        foreach ([
            public_path('pdfs'.DIRECTORY_SEPARATOR.'fees-structure.pdf'),
            public_path('pdfs'.DIRECTORY_SEPARATOR.'cutoff.pdf'),
            public_path('pdfs'.DIRECTORY_SEPARATOR.'existing-fees.pdf'),
            public_path('pdfs'.DIRECTORY_SEPARATOR.'updated-fees.pdf'),
            public_path('pdfs'.DIRECTORY_SEPARATOR.'deletable-fees.pdf'),
            public_path('pdfs'.DIRECTORY_SEPARATOR.'section-delete.pdf'),
        ] as $path) {
            if (File::exists($path)) {
                File::delete($path);
            }
        }
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super']);
    }

    /** @return array<string, mixed> */
    private function sectionPayload(array $overrides = []): array
    {
        return array_merge([
            'slug' => 'custom-admission',
            'navigation_title' => 'Custom Admission Section',
            'title' => 'Custom Admission Section',
            'summary' => 'Section summary',
            'description' => 'Section description',
            'section_type' => 'document_list',
            'has_dropdown' => false,
            'sort_order' => 9,
        ], $overrides);
    }

    /** @return array<string, mixed> */
    private function courseItemPayload(array $overrides = []): array
    {
        return array_merge([
            'item_type' => 'course',
            'title' => 'New Engineering Program',
            'category' => 'UG',
            'intake' => 60,
            'sort_order' => 1,
        ], $overrides);
    }

    /** @return array<string, mixed> */
    private function documentItemPayload(array $overrides = []): array
    {
        return array_merge([
            'item_type' => 'document',
            'title' => 'Admission Document',
            'description' => 'Document description',
            'academic_year' => '2025-26',
            'category' => 'Engineering',
            'sort_order' => 1,
        ], $overrides);
    }

    private function fakePdf(
        string $filename = 'admission.pdf',
        string $content = "%PDF-1.4\nVCET Admission PDF\n%%EOF",
    ): UploadedFile {
        return UploadedFile::fake()->createWithContent($filename, $content);
    }

    #[Test]
    public function seeded_public_admissions_endpoint_returns_existing_sections_and_items(): void
    {
        $this->seed(AdmissionContentSeeder::class);

        $response = $this->getJson('/api/admissions');

        $response->assertOk()
            ->assertJsonCount(6)
            ->assertJsonPath('0.slug', 'courses-intake')
            ->assertJsonPath('0.items.0.title', 'Computer Engineering')
            ->assertJsonPath('5.slug', 'cut-off')
            ->assertJsonPath('5.has_dropdown', true)
            ->assertJsonPath('5.items.0.academic_year', '2025-26');
    }

    #[Test]
    public function admin_all_route_is_not_shadowed_by_slug_binding(): void
    {
        $this->seed(AdmissionContentSeeder::class);

        $this->actingAs($this->admin())
            ->getJson('/api/admissions/all')
            ->assertOk()
            ->assertJsonCount(6);
    }

    #[Test]
    public function admin_can_create_a_section_and_course_item(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/api/admissions', $this->sectionPayload())
            ->assertCreated()
            ->assertJsonPath('section.slug', 'custom-admission');

        $this->actingAs($admin)
            ->postJson('/api/admissions/custom-admission/items', $this->courseItemPayload())
            ->assertCreated()
            ->assertJsonPath('item.title', 'New Engineering Program')
            ->assertJsonPath('item.intake', 60);

        $this->assertDatabaseHas('admission_sections', ['slug' => 'custom-admission']);
        $this->assertDatabaseHas('admission_items', ['title' => 'New Engineering Program', 'item_type' => 'course']);
    }

    #[Test]
    public function public_show_endpoint_returns_section_by_slug_and_filters_inactive_items(): void
    {
        $section = AdmissionSection::factory()->create([
            'slug' => 'courses-intake',
            'is_active' => true,
        ]);

        AdmissionItem::factory()->create([
            'admission_section_id' => $section->id,
            'item_type' => 'course',
            'title' => 'Visible Course',
            'is_active' => true,
        ]);

        AdmissionItem::factory()->create([
            'admission_section_id' => $section->id,
            'item_type' => 'course',
            'title' => 'Hidden Course',
            'is_active' => false,
        ]);

        $this->getJson('/api/admissions/courses-intake')
            ->assertOk()
            ->assertJsonPath('slug', 'courses-intake')
            ->assertJsonCount(1, 'items')
            ->assertJsonPath('items.0.title', 'Visible Course');
    }

    #[Test]
    public function admin_can_update_section_content_used_by_the_website(): void
    {
        $admin = $this->admin();
        $section = AdmissionSection::factory()->create([
            'slug' => 'fees-structure',
            'title' => 'Old Title',
            'summary' => 'Old Summary',
            'content' => ['heading' => 'Old Heading'],
        ]);

        $response = $this->actingAs($admin)
            ->patchJson('/api/admissions/fees-structure', [
                'title' => 'Fees Structure 2025-26',
                'summary' => 'Updated fee structure summary',
                'has_dropdown' => true,
                'dropdown_key' => 'academic_year',
                'content' => [
                    'heading' => 'Fee Structure',
                    'intro' => 'Updated intro from admin.',
                ],
            ]);

        $response->assertOk()
            ->assertJsonPath('section.title', 'Fees Structure 2025-26')
            ->assertJsonPath('section.summary', 'Updated fee structure summary')
            ->assertJsonPath('section.has_dropdown', true)
            ->assertJsonPath('section.dropdown_key', 'academic_year')
            ->assertJsonPath('section.content.heading', 'Fee Structure')
            ->assertJsonPath('section.content.intro', 'Updated intro from admin.');

        $this->assertDatabaseHas('admission_sections', [
            'id' => $section->id,
            'title' => 'Fees Structure 2025-26',
            'summary' => 'Updated fee structure summary',
            'has_dropdown' => true,
            'dropdown_key' => 'academic_year',
        ]);
    }

    #[Test]
    public function uploaded_document_pdfs_are_saved_in_public_pdfs_and_return_public_urls(): void
    {
        $admin = $this->admin();
        AdmissionSection::factory()->create([
            'slug' => 'fees-structure',
            'section_type' => 'document_list',
        ]);

        $response = $this->actingAs($admin)->post('/api/admissions/fees-structure/items', [
            ...$this->documentItemPayload(),
            'pdf' => $this->fakePdf('fees-structure.pdf'),
        ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('item.has_pdf', true)
            ->assertJsonPath('item.pdf_name', 'fees-structure.pdf')
            ->assertJsonPath('item.pdf_url', '/pdfs/fees-structure.pdf')
            ->assertJsonPath('item.document_url', '/pdfs/fees-structure.pdf');

        $this->assertFileExists(public_path('pdfs'.DIRECTORY_SEPARATOR.'fees-structure.pdf'));
        $this->assertDatabaseHas('admission_items', ['title' => 'Admission Document', 'pdf_name' => 'fees-structure.pdf']);
    }

    #[Test]
    public function admin_can_replace_and_remove_uploaded_document_pdfs(): void
    {
        $admin = $this->admin();
        $section = AdmissionSection::factory()->create([
            'slug' => 'fees-structure',
            'section_type' => 'document_list',
        ]);

        File::put(public_path('pdfs'.DIRECTORY_SEPARATOR.'existing-fees.pdf'), "%PDF-1.4\nOLD FEES\n%%EOF");

        $item = AdmissionItem::factory()->create([
            'admission_section_id' => $section->id,
            'item_type' => 'document',
            'title' => 'Editable Fee Structure',
            'external_url' => null,
            'pdf_name' => 'existing-fees.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => File::size(public_path('pdfs'.DIRECTORY_SEPARATOR.'existing-fees.pdf')),
            'pdf_content' => null,
        ]);

        $this->actingAs($admin)->post("/api/admission-items/{$item->id}", [
            '_method' => 'PATCH',
            'title' => 'Editable Fee Structure Updated',
            'pdf' => $this->fakePdf('updated-fees.pdf', "%PDF-1.4\nUPDATED FEES\n%%EOF"),
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('item.title', 'Editable Fee Structure Updated')
            ->assertJsonPath('item.pdf_name', 'updated-fees.pdf')
            ->assertJsonPath('item.pdf_url', '/pdfs/updated-fees.pdf');

        $item->refresh();

        $this->assertSame('updated-fees.pdf', $item->pdf_name);
        $this->assertFileDoesNotExist(public_path('pdfs'.DIRECTORY_SEPARATOR.'existing-fees.pdf'));
        $this->assertFileExists(public_path('pdfs'.DIRECTORY_SEPARATOR.'updated-fees.pdf'));

        $this->actingAs($admin)->post("/api/admission-items/{$item->id}", [
            '_method' => 'PATCH',
            'remove_pdf' => '1',
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('item.has_pdf', false)
            ->assertJsonPath('item.pdf_name', null)
            ->assertJsonPath('item.pdf_url', null)
            ->assertJsonPath('item.document_url', null);

        $item->refresh();

        $this->assertNull($item->pdf_name);
        $this->assertNull($item->pdf_mime_type);
        $this->assertNull($item->pdf_size);
        $this->assertNull($item->pdf_content);
        $this->assertFileDoesNotExist(public_path('pdfs'.DIRECTORY_SEPARATOR.'updated-fees.pdf'));
    }

    #[Test]
    public function public_pdf_endpoint_streams_active_document_pdfs_and_admin_preview_handles_inactive_items(): void
    {
        $pdfContent = "%PDF-1.4\nADMISSION CUT OFF\n%%EOF";
        $section = AdmissionSection::factory()->create(['is_active' => true]);
        $item = AdmissionItem::factory()->create([
            'admission_section_id' => $section->id,
            'item_type' => 'document',
            'is_active' => true,
            'pdf_name' => 'cutoff.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => strlen($pdfContent),
            'pdf_content' => base64_encode(gzencode($pdfContent, 9)),
        ]);

        $this->get("/api/admission-items/{$item->id}/pdf")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename="cutoff.pdf"')
            ->assertSee('ADMISSION CUT OFF', false);

        $item->update(['is_active' => false]);

        $this->get("/api/admission-items/{$item->id}/pdf")
            ->assertNotFound();

        $this->actingAs($this->admin())
            ->get("/api/admission-items/{$item->id}/pdf-preview")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    #[Test]
    public function deleting_an_item_removes_its_uploaded_pdf_from_public_storage(): void
    {
        $admin = $this->admin();
        $section = AdmissionSection::factory()->create([
            'slug' => 'documents-required',
            'section_type' => 'document_list',
        ]);

        File::put(public_path('pdfs'.DIRECTORY_SEPARATOR.'deletable-fees.pdf'), "%PDF-1.4\nDELETE ME\n%%EOF");

        $item = AdmissionItem::factory()->create([
            'admission_section_id' => $section->id,
            'item_type' => 'document',
            'title' => 'Deletable Document',
            'pdf_name' => 'deletable-fees.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => File::size(public_path('pdfs'.DIRECTORY_SEPARATOR.'deletable-fees.pdf')),
        ]);

        $this->actingAs($admin)
            ->deleteJson("/api/admission-items/{$item->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Admission item deleted.');

        $this->assertDatabaseMissing('admission_items', ['id' => $item->id]);
        $this->assertFileDoesNotExist(public_path('pdfs'.DIRECTORY_SEPARATOR.'deletable-fees.pdf'));
    }

    #[Test]
    public function deleting_a_section_removes_nested_uploaded_pdfs_and_content(): void
    {
        $admin = $this->admin();
        $section = AdmissionSection::factory()->create([
            'slug' => 'cut-off',
            'section_type' => 'document_list',
        ]);

        File::put(public_path('pdfs'.DIRECTORY_SEPARATOR.'section-delete.pdf'), "%PDF-1.4\nSECTION DELETE\n%%EOF");

        $item = AdmissionItem::factory()->create([
            'admission_section_id' => $section->id,
            'item_type' => 'document',
            'title' => 'Nested Deletable Document',
            'pdf_name' => 'section-delete.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => File::size(public_path('pdfs'.DIRECTORY_SEPARATOR.'section-delete.pdf')),
        ]);

        $this->actingAs($admin)
            ->deleteJson('/api/admissions/cut-off')
            ->assertOk()
            ->assertJsonPath('message', 'Admission section deleted.');

        $this->assertDatabaseMissing('admission_sections', ['id' => $section->id]);
        $this->assertDatabaseMissing('admission_items', ['id' => $item->id]);
        $this->assertFileDoesNotExist(public_path('pdfs'.DIRECTORY_SEPARATOR.'section-delete.pdf'));
    }
}
