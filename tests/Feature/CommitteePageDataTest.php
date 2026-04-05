<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CommitteePageDataTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super']);
    }

    public function test_committees_sections_support_crud_and_upload_pipeline(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/api/pages/committees/iqac', [
            'objectives' => [
                'Develop quality systems that improve academic and administrative excellence through planned institutional actions.',
            ],
            'members' => [
                ['name' => 'Dr. Quality Lead', 'designation' => 'Chairperson'],
            ],
            'reports' => [
                ['year' => '2025-26', 'file' => UploadedFile::fake()->create('aqar.pdf', 64, 'application/pdf')],
            ],
        ])->assertOk()->assertJsonPath('status', 'success');

        $public = $this->getJson('/api/pages/committees/iqac')
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $pdfPath = (string) data_get($public->json('data'), 'reports.0.fileUrl');
        $this->assertStringStartsWith('/pdfs/Committees/IQAC/', $pdfPath);
        $this->assertFileExists(public_path(ltrim($pdfPath, '/')));

        $this->actingAs($admin)
            ->deleteJson('/api/pages/committees/iqac')
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertFileDoesNotExist(public_path(ltrim($pdfPath, '/')));
    }

    public function test_committee_validation_enforces_limits(): void
    {
        $admin = $this->admin();

        $invalidObjectives = [];
        for ($i = 0; $i < 11; $i++) {
            $invalidObjectives[] = 'This objective is intentionally kept between eighty and hundred chars for count limit check.';
        }

        $this->actingAs($admin)
            ->post('/api/pages/committees/sc-st', [
                'objectives' => $invalidObjectives,
            ])
            ->assertStatus(302)
            ->assertSessionHasErrors('objectives');
    }

    public function test_seeded_committees_content_is_visible_publicly(): void
    {
        $this->seed(\Database\Seeders\CommitteePageContentSeeder::class);

        $slugs = [
            'cdc',
            'iqac',
            'anti-ragging',
            'grievance',
            'sgrc',
            'sc-st',
            'icc',
            'equal-opportunity',
            'sedg',
        ];

        foreach ($slugs as $slug) {
            $this->getJson("/api/pages/committees/{$slug}")
                ->assertOk()
                ->assertJsonPath('status', 'success')
                ->assertJsonPath('data.slug', $slug);
        }

        $this->getJson('/api/pages/committees/icc')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.members.0.email', 'archana.dongre@vcet.edu.in')
            ->assertJsonPath('data.members.0.address', 'K.T.Marg,Vasai Road (W)');
    }

    public function test_icc_crud_persists_email_and_address_fields(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/api/pages/committees/icc', [
            'objectives' => [
                'Create awareness among all employees regarding workplace safety and dignity under applicable law.',
            ],
            'members' => [
                [
                    'post' => 'Presiding Officer',
                    'name' => 'Dr. Archana Dongre',
                    'email' => 'archana.dongre@vcet.edu.in',
                    'contact' => '91-9291500000',
                    'address' => 'K.T.Marg,Vasai Road (W)',
                ],
            ],
        ])->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.members.0.email', 'archana.dongre@vcet.edu.in')
            ->assertJsonPath('data.members.0.address', 'K.T.Marg,Vasai Road (W)');

        $this->actingAs($admin)->post('/api/pages/committees/icc', [
            'objectives' => [
                'Create awareness among all employees regarding workplace safety and dignity under applicable law.',
            ],
            'members' => [
                [
                    'post' => 'Presiding Officer',
                    'name' => 'Dr. Archana Dongre',
                    'email' => 'archana.dongre@vcet.edu.in',
                    'contact' => '91-9291500000',
                    'address' => 'Updated Committee Office, VCET Campus',
                ],
            ],
        ])->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.members.0.address', 'Updated Committee Office, VCET Campus');

        $this->getJson('/api/pages/committees/icc')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.members.0.email', 'archana.dongre@vcet.edu.in')
            ->assertJsonPath('data.members.0.address', 'Updated Committee Office, VCET Campus');

        $this->actingAs($admin)
            ->deleteJson('/api/pages/committees/icc')
            ->assertOk()
            ->assertJsonPath('status', 'success');
    }

    public function test_committees_document_pdf_and_image_upload_update_and_delete_cleanup_work(): void
    {
        $admin = $this->admin();

        $createResponse = $this->actingAs($admin)->post('/api/pages/committees/equal-opportunity', [
            'objectives' => [
                'Ensuring campus accessibility and support equity for students from disadvantaged groups with structured institutional mechanisms.',
            ],
            'activities' => [
                'Orientation and mentoring support sessions for students requiring additional academic and social support.',
            ],
            'documents' => [
                [
                    'title' => 'Equal Opportunity Cell Policy',
                    'file' => UploadedFile::fake()->create('equal-policy.pdf', 64, 'application/pdf'),
                    'image' => UploadedFile::fake()->create('equal-cover.jpg', 64, 'image/jpeg'),
                ],
            ],
        ])->assertOk()->assertJsonPath('status', 'success');

        $createdData = $createResponse->json('data');
        $initialPdfPath = (string) data_get($createdData, 'documents.0.fileUrl');
        $initialImagePath = (string) data_get($createdData, 'documents.0.imageUrl');

        $this->assertStringStartsWith('/pdfs/Committees/Equal Opportunity Cell/', $initialPdfPath);
        $this->assertStringStartsWith('/images/Committees/Equal Opportunity Cell/', $initialImagePath);
        $this->assertFileExists(public_path(ltrim($initialPdfPath, '/')));
        $this->assertFileExists(public_path(ltrim($initialImagePath, '/')));

        $updateResponse = $this->actingAs($admin)->post('/api/pages/committees/equal-opportunity', [
            'objectives' => [
                'Ensuring campus accessibility and support equity for students from disadvantaged groups with structured institutional mechanisms.',
            ],
            'activities' => [
                'Orientation and mentoring support sessions for students requiring additional academic and social support.',
            ],
            'documents' => [
                [
                    'title' => 'Equal Opportunity Cell Policy Updated',
                    'file' => UploadedFile::fake()->create('equal-policy-v2.pdf', 80, 'application/pdf'),
                    'image' => UploadedFile::fake()->create('equal-cover-v2.jpg', 64, 'image/jpeg'),
                ],
            ],
        ])->assertOk()->assertJsonPath('status', 'success');

        $updatedData = $updateResponse->json('data');
        $updatedPdfPath = (string) data_get($updatedData, 'documents.0.fileUrl');
        $updatedImagePath = (string) data_get($updatedData, 'documents.0.imageUrl');

        $this->assertNotSame($initialPdfPath, $updatedPdfPath);
        $this->assertNotSame($initialImagePath, $updatedImagePath);
        $this->assertFileExists(public_path(ltrim($updatedPdfPath, '/')));
        $this->assertFileExists(public_path(ltrim($updatedImagePath, '/')));
        $this->assertFileDoesNotExist(public_path(ltrim($initialPdfPath, '/')));
        $this->assertFileDoesNotExist(public_path(ltrim($initialImagePath, '/')));

        $this->actingAs($admin)
            ->deleteJson('/api/pages/committees/equal-opportunity')
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertFileDoesNotExist(public_path(ltrim($updatedPdfPath, '/')));
        $this->assertFileDoesNotExist(public_path(ltrim($updatedImagePath, '/')));
    }
}
