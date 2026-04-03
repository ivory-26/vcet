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
        for ($i = 0; $i < 7; $i++) {
            $invalidObjectives[] = 'This objective intentionally satisfies minimum length constraints but exceeds allowed item count for validation testing.';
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
    }
}
