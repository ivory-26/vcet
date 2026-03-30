<?php

namespace Tests\Feature;

use App\Models\BestPracticeUpload;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BestPracticeUploadTest extends TestCase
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
        string $filename = 'best-practice.pdf',
        string $content = "%PDF-1.4\nBEST PRACTICE\n%%EOF",
    ): UploadedFile {
        return UploadedFile::fake()->createWithContent($filename, $content);
    }

    #[Test]
    public function public_index_returns_best_practice_uploads_with_pdf_urls(): void
    {
        BestPracticeUpload::query()->create([
            'title' => 'BEST PRACTICE - 3',
            'pdf_name' => 'best-practice.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => 24,
        ]);

        File::put(public_path('pdfs'.DIRECTORY_SEPARATOR.'best-practice.pdf'), "%PDF-1.4\nBEST PRACTICE\n%%EOF");

        $this->getJson('/api/best-practice-uploads')
            ->assertOk()
            ->assertJsonPath('data.0.title', 'BEST PRACTICE - 3')
            ->assertJsonPath('data.0.pdf_url', '/pdfs/best-practice.pdf');
    }

    #[Test]
    public function admin_can_create_best_practice_upload_with_pdf(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post('/api/best-practice-uploads', [
            'title' => 'INSTITUTIONAL DISTINCTIVENESS 2024-25',
            'pdf' => $this->fakePdf('best-practice-2024-25.pdf'),
        ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('data.title', 'INSTITUTIONAL DISTINCTIVENESS 2024-25')
            ->assertJsonPath('data.pdf_name', 'best-practice-2024-25.pdf')
            ->assertJsonPath('data.pdf_url', '/pdfs/best-practice-2024-25.pdf');

        $this->assertDatabaseHas('best_practice_uploads', [
            'title' => 'INSTITUTIONAL DISTINCTIVENESS 2024-25',
            'pdf_name' => 'best-practice-2024-25.pdf',
        ]);
        $this->assertFileExists(public_path('pdfs'.DIRECTORY_SEPARATOR.'best-practice-2024-25.pdf'));
    }

    #[Test]
    public function admin_can_update_best_practice_title_and_replace_pdf(): void
    {
        $admin = $this->admin();
        File::put(public_path('pdfs'.DIRECTORY_SEPARATOR.'bp-old.pdf'), "%PDF-1.4\nOLD\n%%EOF");

        $item = BestPracticeUpload::query()->create([
            'title' => 'BEST PRACTICE OLD',
            'pdf_name' => 'bp-old.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => 10,
        ]);

        $this->actingAs($admin)->post("/api/best-practice-uploads/{$item->id}", [
            '_method' => 'PATCH',
            'title' => 'BEST PRACTICE NEW',
            'pdf' => $this->fakePdf('bp-new.pdf', "%PDF-1.4\nNEW\n%%EOF"),
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('data.title', 'BEST PRACTICE NEW')
            ->assertJsonPath('data.pdf_name', 'bp-new.pdf')
            ->assertJsonPath('data.pdf_url', '/pdfs/bp-new.pdf');

        $this->assertFileDoesNotExist(public_path('pdfs'.DIRECTORY_SEPARATOR.'bp-old.pdf'));
        $this->assertFileExists(public_path('pdfs'.DIRECTORY_SEPARATOR.'bp-new.pdf'));
    }

    #[Test]
    public function admin_can_delete_best_practice_upload_and_it_disappears_from_public_list(): void
    {
        $admin = $this->admin();
        File::put(public_path('pdfs'.DIRECTORY_SEPARATOR.'bp-delete.pdf'), "%PDF-1.4\nDELETE\n%%EOF");

        $item = BestPracticeUpload::query()->create([
            'title' => 'DELETE BEST PRACTICE',
            'pdf_name' => 'bp-delete.pdf',
            'pdf_mime_type' => 'application/pdf',
            'pdf_size' => 9,
        ]);

        $this->actingAs($admin)
            ->deleteJson("/api/best-practice-uploads/{$item->id}")
            ->assertOk();

        $this->assertDatabaseMissing('best_practice_uploads', ['id' => $item->id]);
        $this->assertFileDoesNotExist(public_path('pdfs'.DIRECTORY_SEPARATOR.'bp-delete.pdf'));

        $this->getJson('/api/best-practice-uploads')
            ->assertOk()
            ->assertJsonMissing(['id' => $item->id]);
    }
}

