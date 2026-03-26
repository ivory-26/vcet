<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DepartmentApiContractTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super']);
    }

    /** @return array<string, mixed> */
    private function departmentPayload(array $overrides = []): array
    {
        return array_merge([
            'name'      => 'Computer Engineering',
            'slug'      => 'computer-engineering',
            'is_active' => true,
            'content'   => [
                'about'       => 'Leading dept.',
                'vision'      => 'Excellence in CS.',
                'mission'     => ['Innovate', 'Educate'],
                'dabMembers'  => [['name' => 'Dr. Kumar', 'designation' => 'Advisor', 'organization' => 'IIT']],
                'mou'         => 'TCS, Infosys',
                'patents'     => '3 patents filed',
                'pos'         => 'PO1, PO2',
                'peo'         => 'PEO1',
                'pso'         => 'PSO1',
                'faculty'     => [],
                'toppers'     => [['name' => 'Alice', 'year' => '2023-24', 'cgpa' => '9.8']],
                'syllabus'    => [['year' => 'FE', 'link' => 'https://example.com/fe.pdf']],
                'newsletter'  => [['title' => 'Jan 2024', 'link' => 'https://example.com/jan.pdf']],
                'timetable'   => 'https://example.com/tt.pdf',
            ],
        ], $overrides);
    }

    #[Test]
    public function public_index_only_returns_active_departments(): void
    {
        Department::create($this->departmentPayload(['name' => 'Active Dept',   'slug' => 'active-dept',   'is_active' => true]));
        Department::create($this->departmentPayload(['name' => 'Inactive Dept', 'slug' => 'inactive-dept', 'is_active' => false]));

        $response = $this->getJson('/api/departments');

        $response->assertOk()
            ->assertJsonPath('success', true);

        $names = array_column($response->json('data'), 'name');
        $this->assertContains('Active Dept', $names);
        $this->assertNotContains('Inactive Dept', $names);
    }

    #[Test]
    public function admin_all_returns_all_departments(): void
    {
        $admin = $this->admin();
        Department::create($this->departmentPayload(['is_active' => true]));
        Department::create($this->departmentPayload(['name' => 'Hidden Dept', 'slug' => 'hidden-dept', 'is_active' => false]));

        $response = $this->actingAs($admin)->getJson('/api/departments/all');

        $response->assertOk()
            ->assertJsonPath('success', true);

        $this->assertCount(2, $response->json('data'));
    }

    #[Test]
    public function show_by_id_returns_correct_department(): void
    {
        $dept = Department::create($this->departmentPayload());

        $this->getJson("/api/departments/{$dept->id}")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.slug', 'computer-engineering');
    }

    #[Test]
    public function show_by_slug_returns_correct_department(): void
    {
        Department::create($this->departmentPayload());

        $this->getJson('/api/departments/slug/computer-engineering')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Computer Engineering');
    }

    #[Test]
    public function show_by_slug_returns_404_for_unknown_slug(): void
    {
        $this->getJson('/api/departments/slug/does-not-exist')
            ->assertNotFound();
    }

    #[Test]
    public function store_creates_department_and_returns_201(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->postJson('/api/departments', $this->departmentPayload());

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Computer Engineering')
            ->assertJsonPath('data.slug', 'computer-engineering')
            ->assertJsonStructure(['data' => ['id', 'name', 'slug', 'content', 'is_active', 'created_at', 'updated_at']]);

        $this->assertDatabaseHas('departments', ['slug' => 'computer-engineering']);
    }

    #[Test]
    public function store_rejects_duplicate_slug(): void
    {
        $admin = $this->admin();
        Department::create($this->departmentPayload());

        $this->actingAs($admin)
            ->postJson('/api/departments', $this->departmentPayload())
            ->assertUnprocessable();
    }

    #[Test]
    public function update_changes_department_fields(): void
    {
        $admin = $this->admin();
        $dept  = Department::create($this->departmentPayload());

        $this->actingAs($admin)
            ->patchJson("/api/departments/{$dept->id}", [
                'name'      => 'Renamed Engineering',
                'is_active' => false,
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Renamed Engineering')
            ->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('departments', ['id' => $dept->id, 'name' => 'Renamed Engineering', 'is_active' => false]);
    }

    #[Test]
    public function update_content_json_is_persisted(): void
    {
        $admin = $this->admin();
        $dept  = Department::create($this->departmentPayload());

        $newContent = ['about' => 'Updated about text', 'vision' => 'New vision'];

        $this->actingAs($admin)
            ->patchJson("/api/departments/{$dept->id}", ['content' => $newContent])
            ->assertOk()
            ->assertJsonPath('data.content.about', 'Updated about text');

        $this->assertDatabaseHas('departments', ['id' => $dept->id]);
        $this->assertSame('Updated about text', $dept->fresh()->content['about']);
    }

    #[Test]
    public function destroy_deletes_the_department(): void
    {
        $admin = $this->admin();
        $dept  = Department::create($this->departmentPayload());

        $this->actingAs($admin)
            ->deleteJson("/api/departments/{$dept->id}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('departments', ['id' => $dept->id]);
    }

    #[Test]
    public function public_read_endpoints_do_not_require_authentication(): void
    {
        Department::create($this->departmentPayload());

        $this->getJson('/api/departments')->assertOk();
        $this->getJson('/api/departments/slug/computer-engineering')->assertOk();
    }

    #[Test]
    public function admin_write_endpoints_require_authentication(): void
    {
        $dept = Department::create($this->departmentPayload());

        $this->postJson('/api/departments', $this->departmentPayload(['slug' => 'new-slug']))->assertUnauthorized();
        $this->patchJson("/api/departments/{$dept->id}", ['name' => 'X'])->assertUnauthorized();
        $this->deleteJson("/api/departments/{$dept->id}")->assertUnauthorized();
    }

    #[Test]
    public function admin_all_endpoint_requires_authentication(): void
    {
        $this->getJson('/api/departments/all')->assertUnauthorized();
    }
}
