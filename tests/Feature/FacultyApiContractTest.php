<?php

namespace Tests\Feature;

use App\Models\Faculty;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class FacultyApiContractTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super']);
    }

    /** @return array<string, mixed> */
    private function facultyPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Dr. Alan Turing',
            'department' => 'Computer Engineering',
            'page' => 'Departments',
            'teachingExperience' => 10,
            'industryExperience' => 5,
            'papers' => 20,
            'books' => 2,
            'patents' => 1,
            'dob' => '1912-06-23',
            'joinDate' => '2020-01-01',
            'email' => 'alan@vcet.edu.in',
            'qualification' => 'Ph.D. Computer Science',
            'specialization' => 'Artificial Intelligence',
            'pgProjects' => '15 projects guided',
            'researchDomain' => 'Machine Learning',
            'consultancyProjects' => 'Govt Data Analytics',
            'publications' => [
                'books' => 'Computing Machinery and Intelligence',
                'isbn' => '978-0-123456-47-2',
                'patents' => 'Enigma Decoder',
                'papers' => 'On Computable Numbers',
            ],
            'roles' => 'HOD',
            'awards' => 'Turing Award',
            'onlinePresence' => [
                'website' => 'https://turing.org',
                'youtube' => 'https://youtube.com/@turing',
                'resources' => 'https://github.com/turing',
            ],
            'memberships' => 'IEEE Fellow',
            'designation' => 'Professor',
            'is_active' => true,
        ], $overrides);
    }

    #[Test]
    public function public_index_only_returns_active_faculty(): void
    {
        Faculty::create($this->facultyPayload(['name' => 'Active Prof',   'is_active' => true]));
        Faculty::create($this->facultyPayload(['name' => 'Inactive Prof', 'is_active' => false]));

        $response = $this->getJson('/api/faculty');

        $response->assertOk()
            ->assertJsonPath('success', true);

        $names = array_column($response->json('data'), 'name');
        $this->assertContains('Active Prof', $names);
        $this->assertNotContains('Inactive Prof', $names);
    }

    #[Test]
    public function admin_all_returns_all_faculty(): void
    {
        $admin = $this->admin();
        Faculty::create($this->facultyPayload(['is_active' => true]));
        Faculty::create($this->facultyPayload(['name' => 'Hidden', 'is_active' => false]));

        $response = $this->actingAs($admin)->getJson('/api/faculty/all');

        $response->assertOk()
            ->assertJsonPath('success', true);

        $this->assertCount(2, $response->json('data'));
    }

    #[Test]
    public function show_by_id_returns_correct_faculty(): void
    {
        $faculty = Faculty::create($this->facultyPayload());

        $this->getJson("/api/faculty/{$faculty->id}")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Dr. Alan Turing');
    }

    #[Test]
    public function store_creates_faculty_and_returns_201(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->postJson('/api/faculty', $this->facultyPayload());

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Dr. Alan Turing')
            ->assertJsonPath('data.publications.books', 'Computing Machinery and Intelligence');

        $stored = Faculty::query()->latest('id')->first();
        $this->assertNotNull($stored);
        $this->assertSame('Dr. Alan Turing', data_get($stored->basicInfo, 'fullName'));
    }

    #[Test]
    public function update_changes_faculty_fields(): void
    {
        $admin = $this->admin();
        $faculty = Faculty::create($this->facultyPayload());

        $this->actingAs($admin)
            ->patchJson("/api/faculty/{$faculty->id}", [
                'name' => 'Renamed Prof',
                'is_active' => false,
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Renamed Prof')
            ->assertJsonPath('data.is_active', false);

        $stored = Faculty::query()->find($faculty->id);
        $this->assertNotNull($stored);
        $this->assertSame('Renamed Prof', data_get($stored->basicInfo, 'fullName'));
        $this->assertFalse((bool) data_get($stored->basicInfo, 'isActive', true));
    }

    #[Test]
    public function destroy_deletes_the_faculty(): void
    {
        $admin = $this->admin();
        $faculty = Faculty::create($this->facultyPayload());

        $this->actingAs($admin)
            ->deleteJson("/api/faculty/{$faculty->id}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('faculty', ['id' => $faculty->id]);
    }
}
