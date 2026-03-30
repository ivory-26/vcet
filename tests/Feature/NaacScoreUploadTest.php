<?php

namespace Tests\Feature;

use App\Models\NaacScoreUpload;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class NaacScoreUploadTest extends TestCase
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
        string $filename = 'naac-score.pdf',
        string $content = "%PDF-1.4\nNAAC SCORE\n%%EOF",
    ): UploadedFile {
        return UploadedFile::fake()->createWithContent($filename, $content);
    }

    #[Test]
    public function public_index_returns_naac_score_uploads_with_pdf_urls(): void
    {
        NaacScoreUpload::query()->create([
            'title' => 'NAAC Score 2025 Addendum',
            'pdf_name' => 'naac-score.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => 24,
        ]);

        File::put(public_path('pdfs'.DIRECTORY_SEPARATOR.'naac-score.pdf'), "%PDF-1.4\nNAAC SCORE\n%%EOF");

        $this->getJson('/api/naac-score-uploads')
            ->assertOk()
            ->assertJsonPath('data.0.title', 'NAAC Score 2025 Addendum')
            ->assertJsonPath('data.0.pdf_url', '/pdfs/naac-score.pdf');
    }

    #[Test]
    public function admin_can_create_update_and_delete_naac_score_upload(): void
    {
        $admin = $this->admin();

        $created = $this->actingAs($admin)->post('/api/naac-score-uploads', [
            'title' => 'NAAC Score 2025 Addendum',
            'pdf' => $this->fakePdf('naac-score-addendum.pdf'),
        ], ['Accept' => 'application/json']);

        $created->assertCreated()
            ->assertJsonPath('data.pdf_name', 'naac-score-addendum.pdf')
            ->assertJsonPath('data.pdf_url', '/pdfs/naac-score-addendum.pdf');

        $id = (int) $created->json('data.id');

        $this->actingAs($admin)->patchJson("/api/naac-score-uploads/{$id}", [
            'title' => 'NAAC Score 2025 Revised Addendum',
        ])->assertOk()
            ->assertJsonPath('data.title', 'NAAC Score 2025 Revised Addendum');

        $this->actingAs($admin)->deleteJson("/api/naac-score-uploads/{$id}")
            ->assertOk();

        $this->assertDatabaseMissing('naac_score_uploads', ['id' => $id]);
    }
}

