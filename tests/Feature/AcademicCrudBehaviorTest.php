<?php

namespace Tests\Feature;

use App\Models\Academic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AcademicCrudBehaviorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        File::ensureDirectoryExists(public_path('pdfs'));
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super']);
    }

    #[Test]
    public function deleting_preseeded_calendar_and_booklet_persists_in_db_and_api(): void
    {
        $academic = Academic::singleton();
        $booklets = $academic->program_booklets;
        $calendars = $academic->academic_calendars;

        $this->assertNotEmpty($booklets);
        $this->assertNotEmpty($calendars);

        array_shift($booklets);
        array_shift($calendars);

        $admin = $this->admin();
        $this->actingAs($admin)->post('/api/pages/academics', [
            'programBooklets' => json_encode($booklets),
            'academicCalendars' => json_encode($calendars),
        ], ['Accept' => 'application/json'])->assertOk();

        $public = $this->getJson('/api/pages/academics')->assertOk()->json('data');

        $this->assertCount(count($booklets), $public['programBooklets']);
        $this->assertCount(count($calendars), $public['academicCalendars']);
        $this->assertSame($booklets[0]['title'] ?? null, $public['programBooklets'][0]['title'] ?? null);
        $this->assertSame($calendars[0]['title'] ?? null, $public['academicCalendars'][0]['title'] ?? null);
    }

    #[Test]
    public function can_append_uploaded_items_and_then_delete_them_cleanly(): void
    {
        $admin = $this->admin();
        $initial = $this->getJson('/api/pages/academics')->assertOk()->json('data');

        $booklets = $initial['programBooklets'];
        $calendars = $initial['academicCalendars'];

        $booklets[] = [
            'title' => 'Uploaded Booklet',
            'description' => 'Added by test',
            'year' => '2025-26',
            'fileUrl' => null,
            'fileName' => null,
        ];
        $calendars[] = [
            'title' => 'Uploaded Calendar',
            'description' => 'TEST',
            'year' => '2025-26',
            'fileUrl' => null,
            'fileName' => null,
        ];

        $appendPayload = [
            'programBooklets' => json_encode($booklets),
            'academicCalendars' => json_encode($calendars),
            'programBooklets['.(count($booklets) - 1).'][file]' => UploadedFile::fake()->createWithContent('uploaded-booklet.pdf', "%PDF-1.4\nB\n%%EOF"),
            'academicCalendars['.(count($calendars) - 1).'][file]' => UploadedFile::fake()->createWithContent('uploaded-calendar.pdf', "%PDF-1.4\nC\n%%EOF"),
        ];

        $this->actingAs($admin)->post('/api/pages/academics', $appendPayload, ['Accept' => 'application/json'])->assertOk();

        $afterAppend = $this->getJson('/api/pages/academics')->assertOk()->json('data');
        $this->assertSame('Uploaded Booklet', end($afterAppend['programBooklets'])['title']);
        $this->assertSame('Uploaded Calendar', end($afterAppend['academicCalendars'])['title']);

        $bookletsAfter = $afterAppend['programBooklets'];
        $calendarsAfter = $afterAppend['academicCalendars'];
        array_pop($bookletsAfter);
        array_pop($calendarsAfter);

        $this->actingAs($admin)->post('/api/pages/academics', [
            'programBooklets' => json_encode($bookletsAfter),
            'academicCalendars' => json_encode($calendarsAfter),
        ], ['Accept' => 'application/json'])->assertOk();

        $final = $this->getJson('/api/pages/academics')->assertOk()->json('data');
        $this->assertCount(count($bookletsAfter), $final['programBooklets']);
        $this->assertCount(count($calendarsAfter), $final['academicCalendars']);
        $this->assertFileDoesNotExist(public_path('pdfs'.DIRECTORY_SEPARATOR.'uploaded-booklet.pdf'));
        $this->assertFileDoesNotExist(public_path('pdfs'.DIRECTORY_SEPARATOR.'uploaded-calendar.pdf'));
    }

    #[Test]
    public function omitting_document_lists_preserves_existing_items(): void
    {
        $admin = $this->admin();
        $initial = $this->getJson('/api/pages/academics')->assertOk()->json('data');

        $originalBooklets = $initial['programBooklets'];
        $originalCalendars = $initial['academicCalendars'];

        $this->actingAs($admin)->post('/api/pages/academics', [
            'dean' => json_encode([
                'name' => 'Dr. Updated Dean',
                'qualification' => $initial['dean']['qualification'] ?? '',
                'designation' => $initial['dean']['designation'] ?? '',
                'institution' => $initial['dean']['institution'] ?? '',
                'message' => $initial['dean']['message'] ?? '',
            ]),
            'obe' => json_encode($initial['obe']),
        ], ['Accept' => 'application/json'])->assertOk();

        $updated = $this->getJson('/api/pages/academics')->assertOk()->json('data');

        $this->assertCount(count($originalBooklets), $updated['programBooklets']);
        $this->assertCount(count($originalCalendars), $updated['academicCalendars']);
        $this->assertSame($originalBooklets, $updated['programBooklets']);
        $this->assertSame($originalCalendars, $updated['academicCalendars']);
        $this->assertSame('Dr. Updated Dean', $updated['dean']['name'] ?? null);
    }
}
