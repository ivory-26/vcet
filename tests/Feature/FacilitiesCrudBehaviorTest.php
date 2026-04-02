<?php

namespace Tests\Feature;

use App\Models\PageData;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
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
    public function admin_can_update_library_with_gallery_upload_and_public_can_read_it(): void
    {
        $admin = $this->admin();

        $payload = [
            'slug' => 'library',
            'name' => 'Central Library',
            'description' => 'Knowledge Resource Centre',
            'librarySections' => [
                ['heading' => 'Overview heading', 'paragraph' => str_repeat('A', 160)],
                ['heading' => 'Resources heading', 'paragraph' => str_repeat('B', 160)],
                ['heading' => 'E-Resources heading', 'paragraph' => str_repeat('C', 160)],
            ],
            'stats' => [
                ['label' => 'Books', 'value' => '33979'],
                ['label' => 'Journals', 'value' => '275'],
                ['label' => 'Members', 'value' => '1200'],
            ],
            'facilitiesList' => ['Union Catalogue of books'],
            'memberships' => ['DELNET (Developing Library Network)'],
            'rules' => ['Maintain silence in the premises.'],
            'tabs' => [
                ['label' => 'Overview', 'content' => 'Overview section'],
                ['label' => 'Resources', 'content' => 'Resources section'],
                ['label' => 'Gallery', 'content' => 'Gallery section'],
                ['label' => 'Rules', 'content' => 'Rules section'],
                ['label' => 'Committee', 'content' => 'Committee section'],
            ],
            'committee' => [
                ['name' => 'Ms. Shahista Khan', 'role' => 'Convener', 'sub' => 'ET Department'],
            ],
            'gallery' => [
                [
                    'label' => 'Library Gallery 1',
                    'imageUrl' => UploadedFile::fake()->create('library-1.jpg', 64, 'image/jpeg'),
                ],
            ],
            'contact' => [
                'phone' => '0250 233 8234',
                'email' => 'vcet_inbox@vcet.edu.in',
                'address' => str_repeat('Library Address ', 8),
            ],
        ];

        $response = $this->actingAs($admin)->post('/api/pages/facilities/library', $payload, [
            'Accept' => 'application/json',
        ]);

        $response->assertOk()->assertJsonPath('status', 'success');

        $storedPath = $response->json('data.gallery.0.imageUrl');
        $this->assertIsString($storedPath);
        $this->assertStringStartsWith('/images/Facilities/Library/', $storedPath);
        $this->assertFileExists(public_path(ltrim($storedPath, '/')));

        $public = $this->getJson('/api/pages/facilities/library')
            ->assertOk()
            ->json('data');

        $this->assertSame('Knowledge Resource Centre', $public['description']);
        $this->assertSame($storedPath, $public['gallery'][0]['imageUrl']);

        $this->actingAs($admin)
            ->deleteJson('/api/pages/facilities/library')
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('page_data', ['slug' => 'facilities/library']);
        $this->assertFileDoesNotExist(public_path(ltrim($storedPath, '/')));
    }
}

