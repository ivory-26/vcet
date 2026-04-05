<?php

namespace Tests\Feature;

use App\Models\PageData;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageDataReorderPipelineTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super']);
    }

    public function test_reordered_committees_members_persist_and_public_endpoint_reflects_order(): void
    {
        $admin = $this->admin();

        $payload = [
            'members' => [
                ['post' => 'Member', 'name' => 'Second Member'],
                ['post' => 'Member', 'name' => 'First Member'],
            ],
            'responsibilities' => [
                str_repeat('A', 90),
            ],
        ];

        $this->actingAs($admin)
            ->postJson('/api/pages/committees/cdc', $payload)
            ->assertOk()
            ->assertJsonPath('data.members.0.name', 'Second Member')
            ->assertJsonPath('data.members.0.displayOrder', 1)
            ->assertJsonPath('data.members.1.name', 'First Member')
            ->assertJsonPath('data.members.1.displayOrder', 2);

        $this->getJson('/api/pages/committees/cdc')
            ->assertOk()
            ->assertJsonPath('data.members.0.name', 'Second Member')
            ->assertJsonPath('data.members.0.displayOrder', 1)
            ->assertJsonPath('data.members.1.name', 'First Member')
            ->assertJsonPath('data.members.1.displayOrder', 2);
    }

    public function test_reordered_research_lists_persist_and_public_endpoint_reflects_order(): void
    {
        $admin = $this->admin();

        $payload = [
            'topButtons' => [
                ['label' => 'B Button', 'url' => 'https://example.com/b'],
                ['label' => 'A Button', 'url' => 'https://example.com/a'],
            ],
            'leftLinks' => [
                ['label' => 'L2', 'url' => 'https://example.com/l2'],
                ['label' => 'L1', 'url' => 'https://example.com/l1'],
            ],
            'rightLinks' => [
                ['label' => 'R2', 'url' => 'https://example.com/r2'],
                ['label' => 'R1', 'url' => 'https://example.com/r1'],
            ],
        ];

        $this->actingAs($admin)
            ->postJson('/api/pages/research/downloads', $payload)
            ->assertOk()
            ->assertJsonPath('data.topButtons.0.label', 'B Button')
            ->assertJsonPath('data.topButtons.0.displayOrder', 1)
            ->assertJsonPath('data.topButtons.1.label', 'A Button')
            ->assertJsonPath('data.topButtons.1.displayOrder', 2);

        $this->getJson('/api/pages/research/downloads')
            ->assertOk()
            ->assertJsonPath('data.topButtons.0.label', 'B Button')
            ->assertJsonPath('data.topButtons.0.displayOrder', 1)
            ->assertJsonPath('data.topButtons.1.label', 'A Button')
            ->assertJsonPath('data.topButtons.1.displayOrder', 2);
    }

    public function test_reordered_facilities_items_persist_and_public_endpoint_reflects_order(): void
    {
        $admin = $this->admin();

        $payload = [
            'items' => [
                ['name' => 'Second Item', 'description' => 'Second description'],
                ['name' => 'First Item', 'description' => 'First description'],
            ],
        ];

        $this->actingAs($admin)
            ->postJson('/api/pages/facilities/differently-abled', $payload)
            ->assertOk()
            ->assertJsonPath('data.items.0.name', 'Second Item')
            ->assertJsonPath('data.items.0.displayOrder', 1)
            ->assertJsonPath('data.items.1.name', 'First Item')
            ->assertJsonPath('data.items.1.displayOrder', 2);

        $this->getJson('/api/pages/facilities/differently-abled')
            ->assertOk()
            ->assertJsonPath('data.items.0.name', 'Second Item')
            ->assertJsonPath('data.items.0.displayOrder', 1)
            ->assertJsonPath('data.items.1.name', 'First Item')
            ->assertJsonPath('data.items.1.displayOrder', 2);
    }

    public function test_reordered_student_career_arrays_persist_and_public_endpoint_reflects_order(): void
    {
        $admin = $this->admin();

        $payload = [
            'gallery' => [
                ['label' => 'Second Image', 'img' => '/images/StudentLife/airnova/second.jpg'],
                ['label' => 'First Image', 'img' => '/images/StudentLife/airnova/first.jpg'],
            ],
            'events' => [
                ['title' => 'Second Event', 'desc' => 'Event two'],
                ['title' => 'First Event', 'desc' => 'Event one'],
            ],
        ];

        $this->actingAs($admin)
            ->postJson('/api/pages/student-career/airnova', $payload)
            ->assertOk()
            ->assertJsonPath('data.gallery.0.label', 'Second Image')
            ->assertJsonPath('data.gallery.0.displayOrder', 1)
            ->assertJsonPath('data.gallery.1.label', 'First Image')
            ->assertJsonPath('data.gallery.1.displayOrder', 2)
            ->assertJsonPath('data.events.0.title', 'Second Event')
            ->assertJsonPath('data.events.0.displayOrder', 1)
            ->assertJsonPath('data.events.1.title', 'First Event')
            ->assertJsonPath('data.events.1.displayOrder', 2);

        $this->getJson('/api/pages/student-career/airnova')
            ->assertOk()
            ->assertJsonPath('data.gallery.0.label', 'Second Image')
            ->assertJsonPath('data.gallery.0.displayOrder', 1)
            ->assertJsonPath('data.gallery.1.label', 'First Image')
            ->assertJsonPath('data.gallery.1.displayOrder', 2)
            ->assertJsonPath('data.events.0.title', 'Second Event')
            ->assertJsonPath('data.events.0.displayOrder', 1)
            ->assertJsonPath('data.events.1.title', 'First Event')
            ->assertJsonPath('data.events.1.displayOrder', 2);

        $stored = PageData::query()->where('slug', 'student-career/airnova')->first();
        $this->assertNotNull($stored);
        $this->assertSame(1, data_get($stored->data, 'gallery.0.displayOrder'));
        $this->assertSame(2, data_get($stored->data, 'gallery.1.displayOrder'));
    }
}
