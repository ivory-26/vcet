<?php

namespace Tests\Feature;

use App\Models\PlacementYearStat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PlacementYearStatTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // The seed migration pre-populates 9 rows; truncate for predictable test state.
        PlacementYearStat::query()->delete();
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super']);
    }

    /** @return array<string, mixed> */
    private function validPayload(): array
    {
        return [
            'year'  => '2026-27',
            'count' => 280,
        ];
    }

    // -------------------------------------------------------------------------
    // Public index
    // -------------------------------------------------------------------------

    #[Test]
    public function it_returns_all_stats_ordered_by_sort_order(): void
    {
        PlacementYearStat::factory()->create(['year' => '2024-25', 'count' => 241, 'sort_order' => 2]);
        PlacementYearStat::factory()->create(['year' => '2023-24', 'count' => 228, 'sort_order' => 1]);
        PlacementYearStat::factory()->create(['year' => '2025-26', 'count' => 140, 'sort_order' => 3]);

        $response = $this->getJson('/api/placement-year-stats');

        $response->assertStatus(200);
        $years = array_column($response->json(), 'year');
        $this->assertSame(['2023-24', '2024-25', '2025-26'], $years);
    }

    #[Test]
    public function public_index_returns_expected_json_structure(): void
    {
        PlacementYearStat::factory()->create();

        $this->getJson('/api/placement-year-stats')
            ->assertStatus(200)
            ->assertJsonStructure([
                ['id', 'year', 'count', 'is_covid', 'is_ongoing', 'sort_order'],
            ]);
    }

    #[Test]
    public function public_index_returns_empty_array_when_no_stats_exist(): void
    {
        $this->getJson('/api/placement-year-stats')
            ->assertStatus(200)
            ->assertExactJson([]);
    }

    #[Test]
    public function public_index_does_not_require_authentication(): void
    {
        $this->getJson('/api/placement-year-stats')->assertStatus(200);
    }

    // -------------------------------------------------------------------------
    // Admin — store
    // -------------------------------------------------------------------------

    #[Test]
    public function admin_can_create_a_placement_year_stat(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->postJson('/api/placement-year-stats', $this->validPayload());

        $response->assertStatus(201)
            ->assertJsonFragment(['message' => 'Stat created.'])
            ->assertJsonPath('stat.year', '2026-27')
            ->assertJsonPath('stat.count', 280)
            ->assertJsonPath('stat.is_covid', false)
            ->assertJsonPath('stat.is_ongoing', false);

        $this->assertDatabaseHas('placement_year_stats', ['year' => '2026-27', 'count' => 280]);
    }

    #[Test]
    public function admin_can_create_a_covid_year_stat(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/api/placement-year-stats', [
                ...$this->validPayload(),
                'is_covid' => true,
            ])
            ->assertStatus(201)
            ->assertJsonPath('stat.is_covid', true);

        $this->assertDatabaseHas('placement_year_stats', ['year' => '2026-27', 'is_covid' => true]);
    }

    #[Test]
    public function admin_can_create_an_ongoing_year_stat(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/api/placement-year-stats', [
                ...$this->validPayload(),
                'is_ongoing' => true,
            ])
            ->assertStatus(201)
            ->assertJsonPath('stat.is_ongoing', true);
    }

    #[Test]
    public function store_auto_assigns_sort_order_after_existing_entries(): void
    {
        PlacementYearStat::factory()->create(['sort_order' => 5]);

        $admin = $this->admin();
        $response = $this->actingAs($admin)
            ->postJson('/api/placement-year-stats', $this->validPayload());

        $response->assertStatus(201)
            ->assertJsonPath('stat.sort_order', 6);
    }

    #[Test]
    public function store_accepts_explicit_sort_order(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/api/placement-year-stats', [
                ...$this->validPayload(),
                'sort_order' => 99,
            ])
            ->assertStatus(201)
            ->assertJsonPath('stat.sort_order', 99);
    }

    #[Test]
    public function store_requires_year(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/api/placement-year-stats', ['count' => 250])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['year']);
    }

    #[Test]
    public function store_requires_count(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/api/placement-year-stats', ['year' => '2026-27'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['count']);
    }

    #[Test]
    public function store_rejects_negative_count(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/api/placement-year-stats', ['year' => '2026-27', 'count' => -1])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['count']);
    }

    #[Test]
    public function store_rejects_non_integer_count(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/api/placement-year-stats', ['year' => '2026-27', 'count' => 'not-a-number'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['count']);
    }

    #[Test]
    public function store_rejects_duplicate_year_label(): void
    {
        PlacementYearStat::factory()->create(['year' => '2024-25']);
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/api/placement-year-stats', ['year' => '2024-25', 'count' => 200])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['year']);
    }

    #[Test]
    public function store_rejects_year_label_longer_than_20_characters(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/api/placement-year-stats', [
                'year'  => str_repeat('x', 21),
                'count' => 100,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['year']);
    }

    #[Test]
    public function store_requires_authentication(): void
    {
        $this->postJson('/api/placement-year-stats', $this->validPayload())
            ->assertStatus(401);
    }

    // -------------------------------------------------------------------------
    // Admin — update
    // -------------------------------------------------------------------------

    #[Test]
    public function admin_can_update_count(): void
    {
        $admin = $this->admin();
        $stat = PlacementYearStat::factory()->create(['year' => '2024-25', 'count' => 241]);

        $this->actingAs($admin)
            ->patchJson("/api/placement-year-stats/{$stat->id}", ['count' => 260])
            ->assertStatus(200)
            ->assertJsonFragment(['message' => 'Stat updated.'])
            ->assertJsonPath('stat.count', 260);

        $this->assertDatabaseHas('placement_year_stats', ['id' => $stat->id, 'count' => 260]);
    }

    #[Test]
    public function admin_can_update_year_label(): void
    {
        $admin = $this->admin();
        $stat = PlacementYearStat::factory()->create(['year' => '2024-25']);

        $this->actingAs($admin)
            ->patchJson("/api/placement-year-stats/{$stat->id}", ['year' => '2024-2025'])
            ->assertStatus(200)
            ->assertJsonPath('stat.year', '2024-2025');
    }

    #[Test]
    public function admin_can_toggle_is_covid(): void
    {
        $admin = $this->admin();
        $stat = PlacementYearStat::factory()->create(['is_covid' => false]);

        $this->actingAs($admin)
            ->patchJson("/api/placement-year-stats/{$stat->id}", ['is_covid' => true])
            ->assertStatus(200)
            ->assertJsonPath('stat.is_covid', true);

        $this->assertDatabaseHas('placement_year_stats', ['id' => $stat->id, 'is_covid' => true]);
    }

    #[Test]
    public function admin_can_toggle_is_ongoing(): void
    {
        $admin = $this->admin();
        $stat = PlacementYearStat::factory()->ongoing()->create();

        $this->actingAs($admin)
            ->patchJson("/api/placement-year-stats/{$stat->id}", ['is_ongoing' => false])
            ->assertStatus(200)
            ->assertJsonPath('stat.is_ongoing', false);
    }

    #[Test]
    public function admin_can_update_sort_order(): void
    {
        $admin = $this->admin();
        $stat = PlacementYearStat::factory()->create(['sort_order' => 3]);

        $this->actingAs($admin)
            ->patchJson("/api/placement-year-stats/{$stat->id}", ['sort_order' => 1])
            ->assertStatus(200)
            ->assertJsonPath('stat.sort_order', 1);
    }

    #[Test]
    public function update_partial_patch_does_not_overwrite_other_fields(): void
    {
        $admin = $this->admin();
        $stat = PlacementYearStat::factory()->covid()->create(['year' => '2020-21', 'count' => 305]);

        // Only update count — is_covid should remain true
        $this->actingAs($admin)
            ->patchJson("/api/placement-year-stats/{$stat->id}", ['count' => 310])
            ->assertStatus(200)
            ->assertJsonPath('stat.is_covid', true)
            ->assertJsonPath('stat.year', '2020-21');
    }

    #[Test]
    public function update_rejects_year_label_already_used_by_another_row(): void
    {
        PlacementYearStat::factory()->create(['year' => '2023-24']);
        $stat = PlacementYearStat::factory()->create(['year' => '2024-25']);
        $admin = $this->admin();

        $this->actingAs($admin)
            ->patchJson("/api/placement-year-stats/{$stat->id}", ['year' => '2023-24'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['year']);
    }

    #[Test]
    public function update_allows_saving_same_year_label_on_the_same_row(): void
    {
        $stat = PlacementYearStat::factory()->create(['year' => '2024-25', 'count' => 241]);
        $admin = $this->admin();

        // Sending same year + different count should succeed (not a duplicate)
        $this->actingAs($admin)
            ->patchJson("/api/placement-year-stats/{$stat->id}", ['year' => '2024-25', 'count' => 260])
            ->assertStatus(200)
            ->assertJsonPath('stat.count', 260);
    }

    #[Test]
    public function update_rejects_negative_count(): void
    {
        $admin = $this->admin();
        $stat = PlacementYearStat::factory()->create();

        $this->actingAs($admin)
            ->patchJson("/api/placement-year-stats/{$stat->id}", ['count' => -5])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['count']);
    }

    #[Test]
    public function update_returns_404_for_nonexistent_stat(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->patchJson('/api/placement-year-stats/99999', ['count' => 200])
            ->assertStatus(404);
    }

    #[Test]
    public function update_requires_authentication(): void
    {
        $stat = PlacementYearStat::factory()->create();

        $this->patchJson("/api/placement-year-stats/{$stat->id}", ['count' => 200])
            ->assertStatus(401);
    }

    // -------------------------------------------------------------------------
    // Admin — destroy
    // -------------------------------------------------------------------------

    #[Test]
    public function admin_can_delete_a_placement_year_stat(): void
    {
        $admin = $this->admin();
        $stat = PlacementYearStat::factory()->create();

        $this->actingAs($admin)
            ->deleteJson("/api/placement-year-stats/{$stat->id}")
            ->assertStatus(200)
            ->assertJsonFragment(['message' => 'Stat deleted.']);

        $this->assertDatabaseMissing('placement_year_stats', ['id' => $stat->id]);
    }

    #[Test]
    public function deleted_stat_no_longer_appears_in_public_index(): void
    {
        $admin = $this->admin();
        $stat = PlacementYearStat::factory()->create(['year' => '2026-27']);

        $this->actingAs($admin)->deleteJson("/api/placement-year-stats/{$stat->id}");

        $response = $this->getJson('/api/placement-year-stats');
        $years = array_column($response->json(), 'year');
        $this->assertNotContains('2026-27', $years);
    }

    #[Test]
    public function destroy_returns_404_for_nonexistent_stat(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->deleteJson('/api/placement-year-stats/99999')
            ->assertStatus(404);
    }

    #[Test]
    public function destroy_requires_authentication(): void
    {
        $stat = PlacementYearStat::factory()->create();

        $this->deleteJson("/api/placement-year-stats/{$stat->id}")
            ->assertStatus(401);
    }
}
