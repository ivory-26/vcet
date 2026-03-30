<?php

namespace Tests\Feature;

use App\Models\SssReportUpload;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SssReportUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        File::ensureDirectoryExists(public_path('pdfs'));
        File::cleanDirectory(public_path('pdfs'));
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super']);
    }

    private function fakePdf(
        string $filename = 'sss-report.pdf',
        string $content = "%PDF-1.4\nSSS REPORT\n%%EOF",
    ): UploadedFile {
        return UploadedFile::fake()->createWithContent($filename, $content);
    }

    #[Test]
    public function public_index_returns_sss_uploads_with_pdf_urls(): void
    {
        SssReportUpload::query()->create([
            'title' => 'SSS REPORT 2023-24',
            'pdf_name' => 'sss-report.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => 24,
        ]);

        File::put(public_path('pdfs'.DIRECTORY_SEPARATOR.'sss-report.pdf'), "%PDF-1.4\nSSS REPORT\n%%EOF");

        $this->getJson('/api/sss-report-uploads')
            ->assertOk()
            ->assertJsonPath('data.0.title', 'SSS REPORT 2023-24')
            ->assertJsonPath('data.0.pdf_url', '/pdfs/sss-report.pdf');
    }

    #[Test]
    public function admin_can_create_sss_upload_with_pdf(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post('/api/sss-report-uploads', [
            'title' => 'SSS REPORT 2024-25',
            'pdf' => $this->fakePdf('sss-2024-25.pdf'),
        ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('data.title', 'SSS REPORT 2024-25')
            ->assertJsonPath('data.pdf_name', 'sss-2024-25.pdf')
            ->assertJsonPath('data.pdf_url', '/pdfs/sss-2024-25.pdf');

        $this->assertDatabaseHas('sss_report_uploads', [
            'title' => 'SSS REPORT 2024-25',
            'pdf_name' => 'sss-2024-25.pdf',
        ]);
        $this->assertFileExists(public_path('pdfs'.DIRECTORY_SEPARATOR.'sss-2024-25.pdf'));
    }

    #[Test]
    public function store_requires_authentication(): void
    {
        $this->postJson('/api/sss-report-uploads', [
            'title' => 'SSS REPORT 2024-25',
        ])->assertStatus(401);
    }

    #[Test]
    public function admin_can_update_title_without_reuploading_pdf(): void
    {
        $admin = $this->admin();
        File::put(public_path('pdfs'.DIRECTORY_SEPARATOR.'existing.pdf'), "%PDF-1.4\nEXISTING\n%%EOF");

        $item = SssReportUpload::query()->create([
            'title' => 'SSS REPORT OLD',
            'pdf_name' => 'existing.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => 12,
        ]);

        $this->actingAs($admin)
            ->patchJson("/api/sss-report-uploads/{$item->id}", [
                'title' => 'SSS REPORT UPDATED',
            ])
            ->assertOk()
            ->assertJsonPath('data.title', 'SSS REPORT UPDATED')
            ->assertJsonPath('data.pdf_name', 'existing.pdf');

        $this->assertFileExists(public_path('pdfs'.DIRECTORY_SEPARATOR.'existing.pdf'));
    }

    #[Test]
    public function admin_can_replace_pdf_and_old_pdf_is_deleted(): void
    {
        $admin = $this->admin();
        File::put(public_path('pdfs'.DIRECTORY_SEPARATOR.'old-file.pdf'), "%PDF-1.4\nOLD\n%%EOF");

        $item = SssReportUpload::query()->create([
            'title' => 'SSS REPORT OLD FILE',
            'pdf_name' => 'old-file.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => 10,
        ]);

        $this->actingAs($admin)->post("/api/sss-report-uploads/{$item->id}", [
            '_method' => 'PATCH',
            'title' => 'SSS REPORT NEW FILE',
            'pdf' => $this->fakePdf('new-file.pdf', "%PDF-1.4\nNEW\n%%EOF"),
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('data.title', 'SSS REPORT NEW FILE')
            ->assertJsonPath('data.pdf_name', 'new-file.pdf')
            ->assertJsonPath('data.pdf_url', '/pdfs/new-file.pdf');

        $this->assertFileDoesNotExist(public_path('pdfs'.DIRECTORY_SEPARATOR.'old-file.pdf'));
        $this->assertFileExists(public_path('pdfs'.DIRECTORY_SEPARATOR.'new-file.pdf'));
    }

    #[Test]
    public function admin_can_delete_sss_upload_and_it_disappears_from_public_list(): void
    {
        $admin = $this->admin();
        File::put(public_path('pdfs'.DIRECTORY_SEPARATOR.'delete-me.pdf'), "%PDF-1.4\nDELETE\n%%EOF");

        $item = SssReportUpload::query()->create([
            'title' => 'DELETE ME',
            'pdf_name' => 'delete-me.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => 9,
        ]);

        $this->actingAs($admin)
            ->deleteJson("/api/sss-report-uploads/{$item->id}")
            ->assertOk();

        $this->assertDatabaseMissing('sss_report_uploads', ['id' => $item->id]);
        $this->assertFileDoesNotExist(public_path('pdfs'.DIRECTORY_SEPARATOR.'delete-me.pdf'));

        $this->getJson('/api/sss-report-uploads')
            ->assertOk()
            ->assertJsonMissing(['id' => $item->id]);
    }

    #[Test]
    public function public_pdf_endpoint_streams_file_inline(): void
    {
        $item = SssReportUpload::query()->create([
            'title' => 'INLINE PDF',
            'pdf_name' => 'inline.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => 20,
        ]);
        File::put(public_path('pdfs'.DIRECTORY_SEPARATOR.'inline.pdf'), "%PDF-1.4\nINLINE\n%%EOF");

        $this->get("/api/sss-report-uploads/{$item->id}/pdf")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename="inline.pdf"')
            ->assertSee('%PDF-1.4', false);
    }
}

