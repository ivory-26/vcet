<?php

namespace Tests\Feature;

use App\Models\PageData;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AboutPageDataTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super']);
    }

    #[Test]
    public function public_about_endpoint_returns_section_data(): void
    {
        PageData::query()->create([
            'slug' => 'about/overview',
            'data' => ['name' => 'Institute Overview', 'paragraphs' => ['A', 'B', 'C']],
        ]);

        $this->getJson('/api/pages/about/overview')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.name', 'Institute Overview');
    }

    #[Test]
    public function admin_can_update_about_overview_and_data_is_normalized(): void
    {
        $admin = $this->admin();

        $payload = [
            'name' => 'Institute Overview',
            'description' => 'Institutional history',
            'paragraphs' => [
                str_repeat('A', 500),
                str_repeat('B', 500),
                str_repeat('C', 500),
            ],
            'accreditation' => [
                'Approved by AICTE',
                'DTE Maharashtra',
                'Affiliated to University of Mumbai',
                'NBA Accredited',
            ],
            'facts' => [
                ['label' => 'Established', 'value' => '1994'],
                ['label' => 'Campus Acres', 'value' => '12.27'],
                ['label' => 'Students', 'value' => '5000+'],
                ['label' => 'Faculty', 'value' => '200+'],
            ],
        ];

        $this->actingAs($admin)
            ->postJson('/api/pages/about/overview', $payload)
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.slug', 'overview')
            ->assertJsonPath('data.facts.0.displayOrder', 1)
            ->assertJsonPath('data.facts.0.isActive', true);

        $record = PageData::query()->where('slug', 'about/overview')->first();
        $this->assertNotNull($record);
        $this->assertSame('overview', $record->data['slug']);
    }

    #[Test]
    public function about_code_of_conduct_requires_rules_and_rule_descriptions(): void
    {
        $admin = $this->admin();

        $payload = [
            'name' => 'Code of Conduct',
            'description' => 'Rules',
            'conductSections' => [
                [
                    'title' => 'Students',
                    'description' => str_repeat('A', 90),
                    'rules' => [
                        ['title' => 'Discipline', 'description' => str_repeat('B', 140)],
                    ],
                ],
                [
                    'title' => 'Faculty',
                    'description' => str_repeat('C', 90),
                    'rules' => [
                        ['title' => 'Integrity', 'description' => str_repeat('D', 140)],
                        ['title' => 'Development', 'description' => str_repeat('E', 140)],
                    ],
                ],
                [
                    'title' => 'Staff',
                    'description' => str_repeat('F', 90),
                    'rules' => [
                        ['title' => 'Behavior', 'description' => str_repeat('G', 140)],
                        ['title' => 'Accountability', 'description' => str_repeat('H', 140)],
                    ],
                ],
            ],
        ];

        $this->actingAs($admin)
            ->postJson('/api/pages/about/code-of-conduct', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['conductSections.0.rules']);
    }

    #[Test]
    public function admin_can_delete_about_section(): void
    {
        $admin = $this->admin();

        PageData::query()->create([
            'slug' => 'about/administration',
            'data' => ['name' => 'Administration'],
        ]);

        $this->actingAs($admin)
            ->deleteJson('/api/pages/about/administration')
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('page_data', ['slug' => 'about/administration']);
    }

    #[Test]
    public function about_uploads_are_stored_in_section_specific_public_folders(): void
    {
        $admin = $this->admin();

        $presidentPayload = [
            'intro' => [
                'name' => 'Mr. President',
                'role' => 'President',
                'highlightQuote' => str_repeat('Q', 120),
                'closingQuote' => str_repeat('C', 200),
                'image' => UploadedFile::fake()->create('president.jpg', 200, 'image/jpeg'),
            ],
            'messageParagraphs' => [
                str_repeat('A', 360),
                str_repeat('B', 360),
                str_repeat('C', 360),
            ],
        ];

        $imageResponse = $this->actingAs($admin)->post('/api/pages/about/president-desk', $presidentPayload);
        $imageResponse->assertOk();
        $storedImage = (string) data_get($imageResponse->json(), 'data.intro.image', '');
        $this->assertStringStartsWith('/images/About Us/President_s Desk/', $storedImage);
        $this->assertTrue(File::exists(public_path(ltrim($storedImage, '/'))));

        $strategicPayload = [
            'documents' => [
                ['label' => 'Plan 1', 'year' => '2024-25', 'fileUrl' => UploadedFile::fake()->create('plan-1.pdf', 120, 'application/pdf')],
                ['label' => 'Plan 2', 'year' => '2023-24', 'fileUrl' => UploadedFile::fake()->create('plan-2.pdf', 120, 'application/pdf')],
                ['label' => 'Plan 3', 'year' => '2022-23', 'fileUrl' => UploadedFile::fake()->create('plan-3.pdf', 120, 'application/pdf')],
                ['label' => 'Plan 4', 'year' => '2021-22', 'fileUrl' => UploadedFile::fake()->create('plan-4.pdf', 120, 'application/pdf')],
                ['label' => 'Plan 5', 'year' => '2020-21', 'fileUrl' => UploadedFile::fake()->create('plan-5.pdf', 120, 'application/pdf')],
            ],
        ];

        $pdfResponse = $this->actingAs($admin)->post('/api/pages/about/strategic-plan', $strategicPayload);
        $pdfResponse->assertOk();
        $storedPdf = (string) data_get($pdfResponse->json(), 'data.documents.0.fileUrl', '');
        $this->assertStringStartsWith('/pdfs/About Us/Strategic Plan/', $storedPdf);
        $this->assertTrue(File::exists(public_path(ltrim($storedPdf, '/'))));
    }

    #[Test]
    public function replacing_about_uploads_removes_previous_files_from_disk(): void
    {
        $admin = $this->admin();

        $firstResponse = $this->actingAs($admin)->post('/api/pages/about/president-desk', [
            'intro' => [
                'name' => 'Mr. President',
                'role' => 'President',
                'highlightQuote' => str_repeat('Q', 120),
                'closingQuote' => str_repeat('C', 200),
                'image' => UploadedFile::fake()->create('first.jpg', 200, 'image/jpeg'),
            ],
            'messageParagraphs' => [str_repeat('A', 360), str_repeat('B', 360), str_repeat('C', 360)],
        ]);

        $firstResponse->assertOk();
        $firstImagePath = (string) data_get($firstResponse->json(), 'data.intro.image', '');
        $this->assertTrue(File::exists(public_path(ltrim($firstImagePath, '/'))));

        $secondResponse = $this->actingAs($admin)->post('/api/pages/about/president-desk', [
            'intro' => [
                'name' => 'Mr. President',
                'role' => 'President',
                'highlightQuote' => str_repeat('Q', 120),
                'closingQuote' => str_repeat('C', 200),
                'image' => UploadedFile::fake()->create('second.jpg', 200, 'image/jpeg'),
            ],
            'messageParagraphs' => [str_repeat('A', 360), str_repeat('B', 360), str_repeat('C', 360)],
        ]);

        $secondResponse->assertOk();
        $secondImagePath = (string) data_get($secondResponse->json(), 'data.intro.image', '');
        $this->assertNotSame($firstImagePath, $secondImagePath);
        $this->assertFalse(File::exists(public_path(ltrim($firstImagePath, '/'))));
        $this->assertTrue(File::exists(public_path(ltrim($secondImagePath, '/'))));
    }

    #[Test]
    public function deleting_about_section_removes_managed_files_from_disk(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post('/api/pages/about/strategic-plan', [
            'documents' => [
                ['label' => 'Plan 1', 'year' => '2024-25', 'fileUrl' => UploadedFile::fake()->create('plan-1.pdf', 120, 'application/pdf')],
                ['label' => 'Plan 2', 'year' => '2023-24', 'fileUrl' => UploadedFile::fake()->create('plan-2.pdf', 120, 'application/pdf')],
                ['label' => 'Plan 3', 'year' => '2022-23', 'fileUrl' => UploadedFile::fake()->create('plan-3.pdf', 120, 'application/pdf')],
                ['label' => 'Plan 4', 'year' => '2021-22', 'fileUrl' => UploadedFile::fake()->create('plan-4.pdf', 120, 'application/pdf')],
                ['label' => 'Plan 5', 'year' => '2020-21', 'fileUrl' => UploadedFile::fake()->create('plan-5.pdf', 120, 'application/pdf')],
            ],
        ]);

        $response->assertOk();
        $storedPdf = (string) data_get($response->json(), 'data.documents.0.fileUrl', '');
        $this->assertTrue(File::exists(public_path(ltrim($storedPdf, '/'))));

        $this->actingAs($admin)
            ->deleteJson('/api/pages/about/strategic-plan')
            ->assertOk();

        $this->assertFalse(File::exists(public_path(ltrim($storedPdf, '/'))));
    }
}
