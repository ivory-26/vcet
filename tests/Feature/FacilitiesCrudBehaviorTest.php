<?php

namespace Tests\Feature;

use App\Models\PageData;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class FacilitiesCrudBehaviorTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super']);
    }

    #[Test]
    #[DataProvider('facilitiesSlugProvider')]
    public function admin_can_crud_each_facility_section_for_preseeded_and_manual_data(string $slug): void
    {
        $admin = $this->admin();
        $recordSlug = "facilities/{$slug}";

        // Existing (preseeded-like) content should be updatable.
        PageData::query()->create([
            'slug' => $recordSlug,
            'data' => $this->payloadFor($slug, false),
        ]);

        $this->getJson("/api/pages/facilities/{$slug}")
            ->assertOk()
            ->assertJsonPath('status', 'success');

        // Update with uploaded image.
        $firstUpdate = $this->actingAs($admin)->post("/api/pages/facilities/{$slug}", $this->payloadFor($slug, true), [
            'Accept' => 'application/json',
        ]);
        $firstUpdate->assertOk()->assertJsonPath('status', 'success')->assertJsonPath('data.slug', $slug);

        $uploadedImagePath = $this->extractImagePath($slug, $firstUpdate->json('data'));
        $this->assertNotNull($uploadedImagePath, "Expected uploaded image path for slug {$slug}.");
        $this->assertStringStartsWith('/images/Facilities/', $uploadedImagePath);
        $this->assertFileExists(public_path(ltrim($uploadedImagePath, '/')));

        $this->getJson("/api/pages/facilities/{$slug}")
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.slug', $slug);

        // Update again with non-upload payload (manual-like values); old managed upload should be cleaned.
        $this->actingAs($admin)->post("/api/pages/facilities/{$slug}", $this->payloadFor($slug, false), [
            'Accept' => 'application/json',
        ])->assertOk()->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('page_data', ['slug' => $recordSlug]);
        $this->assertFileDoesNotExist(public_path(ltrim($uploadedImagePath, '/')));

        // Delete should remove manual + preseeded record.
        $this->actingAs($admin)
            ->deleteJson("/api/pages/facilities/{$slug}")
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('page_data', ['slug' => $recordSlug]);
    }

    public static function facilitiesSlugProvider(): array
    {
        return [
            ['central-computing'],
            ['counselling-cell'],
            ['differently-abled'],
            ['health-facilities'],
            ['ladies-common-room'],
            ['library'],
            ['sports-gymkhana'],
        ];
    }

    private function payloadFor(string $slug, bool $withUpload): array
    {
        return match ($slug) {
            'central-computing' => [
                'stats' => [
                    ['label' => 'Labs', 'value' => '06'],
                    ['label' => 'PCs', 'value' => '230'],
                ],
                'staff' => [
                    ['name' => 'Staff One', 'role' => 'Incharge', 'desc' => 'Support team'],
                ],
                'labs' => [
                    [
                        'name' => 'Lab A',
                        'pcCount' => '40',
                        'specs' => 'i7 / 16GB',
                        'specLine' => 'High performance systems',
                        'imageUrl' => $withUpload
                            ? UploadedFile::fake()->create('central-lab.jpg', 64, 'image/jpeg')
                            : null,
                    ],
                ],
            ],
            'counselling-cell' => [
                'general' => [
                    'title' => 'About Counselling Cell',
                    'description' => 'Guidance and mentoring support for students.',
                ],
                'staff' => [
                    [
                        'name' => 'Counsellor One',
                        'role' => 'Psychologist',
                        'desc' => 'Certified counsellor',
                        'imageUrl' => $withUpload
                            ? UploadedFile::fake()->create('counsellor.jpg', 64, 'image/jpeg')
                            : null,
                    ],
                ],
                'mentors' => [
                    ['title' => 'Academic Mentoring', 'description' => 'Track and support progress.'],
                ],
            ],
            'differently-abled', 'health-facilities' => [
                'items' => [
                    [
                        'name' => 'Support Facility 1',
                        'description' => 'Accessible and maintained support unit.',
                        'icon' => '♿',
                        'imageUrl' => $withUpload
                            ? UploadedFile::fake()->create('facility.jpg', 64, 'image/jpeg')
                            : null,
                    ],
                ],
            ],
            'ladies-common-room' => [
                'general' => [
                    'title' => 'Overview',
                    'description' => 'Dedicated safe and comfortable shared space.',
                    'imageUrl' => null,
                ],
                'additionalAmenities' => [
                    [
                        'name' => 'Mirror',
                        'description' => 'Useful amenity for students.',
                        'imageUrl' => $withUpload
                            ? UploadedFile::fake()->create('amenity.jpg', 64, 'image/jpeg')
                            : null,
                    ],
                ],
            ],
            'library' => [
                'librarySections' => [
                    ['heading' => 'Overview', 'paragraph' => str_repeat('A', 160)],
                ],
                'stats' => [
                    ['label' => 'Books', 'value' => '33979'],
                ],
                'facilitiesList' => ['Union catalogue and reading hall'],
                'memberships' => ['DELNET'],
                'rules' => ['Maintain silence.'],
                'tabs' => [
                    ['label' => 'Overview', 'content' => 'Overview section'],
                ],
                'committee' => [
                    ['name' => 'Member One', 'role' => 'Convener', 'sub' => 'ET'],
                ],
                'gallery' => [
                    [
                        'label' => 'Gallery 1',
                        'imageUrl' => $withUpload
                            ? UploadedFile::fake()->create('library.jpg', 64, 'image/jpeg')
                            : null,
                    ],
                ],
                'contact' => [
                    'phone' => '0250 233 8234',
                    'email' => 'library@vcet.edu.in',
                    'address' => str_repeat('Library Address ', 8),
                ],
            ],
            'sports-gymkhana' => [
                'sports' => [
                    ['name' => 'Cricket', 'icon' => '🏏'],
                ],
                'achievements' => ['University level winner'],
                'results' => [
                    ['year' => '2025', 'cricket' => 'Winner', 'football' => 'Runner Up', 'kabaddi' => 'Semi Finalist'],
                ],
                'rules' => ['Follow code of conduct in sports premises.'],
                'gallery' => [
                    [
                        'label' => 'Sports Gallery 1',
                        'imageUrl' => $withUpload
                            ? UploadedFile::fake()->create('sports.jpg', 64, 'image/jpeg')
                            : null,
                    ],
                ],
            ],
            default => [],
        };
    }

    private function extractImagePath(string $slug, mixed $data): ?string
    {
        if (! is_array($data)) {
            return null;
        }

        return match ($slug) {
            'central-computing' => data_get($data, 'labs.0.imageUrl'),
            'counselling-cell' => data_get($data, 'staff.0.imageUrl'),
            'differently-abled', 'health-facilities' => data_get($data, 'items.0.imageUrl'),
            'ladies-common-room' => data_get($data, 'additionalAmenities.0.imageUrl'),
            'library', 'sports-gymkhana' => data_get($data, 'gallery.0.imageUrl'),
            default => null,
        };
    }
}
