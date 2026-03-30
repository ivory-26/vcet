<?php

namespace Tests\Feature;

use App\Models\PageData;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
