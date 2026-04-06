<?php

namespace Tests\Feature;

use App\Models\HomepageBanner;
use App\Models\User;
use Database\Seeders\HomepageBannerSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class HomepageBannerApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        File::ensureDirectoryExists(public_path('images/home'));

        File::put(public_path('images/home/highest-package-banner.jpg'), 'seed-image-1');
        File::put(public_path('images/home/aicte-pamphlet-banner.jpg'), 'seed-image-2');
        File::put(public_path('images/home/unwanted-extra-banner.png'), 'seed-image-extra');
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super']);
    }

    #[Test]
    public function seeder_imports_existing_home_images_as_fixed_homepage_banners(): void
    {
        $this->seed(HomepageBannerSeeder::class);

        $this->assertDatabaseCount('homepage_banners', 2);
        $this->assertDatabaseHas('homepage_banners', [
            'image_name' => 'home/highest-package-banner.jpg',
            'is_fixed' => true,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('homepage_banners', [
            'image_name' => 'home/aicte-pamphlet-banner.jpg',
            'is_fixed' => true,
            'is_active' => true,
        ]);
        $this->assertDatabaseMissing('homepage_banners', [
            'image_name' => 'home/unwanted-extra-banner.png',
        ]);
    }

    #[Test]
    public function seeder_removes_accidentally_seeded_fixed_banners_that_are_not_whitelisted(): void
    {
        HomepageBanner::query()->create([
            'title' => 'Bad Fixed Banner',
            'description' => 'Should be removed by seeder cleanup',
            'image_name' => 'home/moctale-review-ivory26-hardcore-henry-ba88923f.png',
            'image_mime_type' => 'image/png',
            'image_size' => 123,
            'sort_order' => 99,
            'is_active' => true,
            'is_fixed' => true,
        ]);

        $this->seed(HomepageBannerSeeder::class);

        $this->assertDatabaseMissing('homepage_banners', [
            'image_name' => 'home/moctale-review-ivory26-hardcore-henry-ba88923f.png',
            'is_fixed' => true,
        ]);
        $this->assertDatabaseCount('homepage_banners', 2);
    }

    #[Test]
    public function public_homepage_banners_list_returns_seeded_items_with_image_url(): void
    {
        $this->seed(HomepageBannerSeeder::class);

        $response = $this->getJson('/api/homepage-banners?all=true');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(2, 'data');

        $first = $response->json('data.0');
        $this->assertNotEmpty($first['image_url']);
        $this->assertStringContainsString('/api/homepage-banners/', $first['image_url']);
    }

    #[Test]
    public function admin_can_create_update_and_delete_manual_homepage_banner(): void
    {
        $admin = $this->admin();

        $createResponse = $this->actingAs($admin)
            ->post('/api/homepage-banners', [
                'title' => 'Manual Banner',
                'description' => 'Manual description',
                'sort_order' => 50,
                'is_active' => '1',
                'image' => UploadedFile::fake()->create('manual-banner.jpg', 80, 'image/jpeg'),
            ]);

        $createResponse->assertCreated()->assertJsonPath('success', true);

        $id = (int) $createResponse->json('data.id');
        $imageName = (string) $createResponse->json('data.image_name');

        $this->assertDatabaseHas('homepage_banners', [
            'id' => $id,
            'title' => 'Manual Banner',
            'is_fixed' => false,
        ]);
        $this->assertFileExists(public_path('images/'.$imageName));

        $updateResponse = $this->actingAs($admin)
            ->post('/api/homepage-banners/'.$id, [
                '_method' => 'PATCH',
                'description' => 'Updated description',
                'sort_order' => 3,
                'image' => UploadedFile::fake()->create('manual-banner-updated.webp', 90, 'image/webp'),
            ]);

        $updateResponse->assertOk()
            ->assertJsonPath('data.description', 'Updated description')
            ->assertJsonPath('data.sort_order', 3);

        $updatedImageName = (string) $updateResponse->json('data.image_name');
        $this->assertFileExists(public_path('images/'.$updatedImageName));

        $this->actingAs($admin)
            ->deleteJson('/api/homepage-banners/'.$id)
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('homepage_banners', ['id' => $id]);
        $this->assertFileDoesNotExist(public_path('images/'.$updatedImageName));
    }

    #[Test]
    public function fixed_seeded_homepage_banner_cannot_be_deleted(): void
    {
        $this->seed(HomepageBannerSeeder::class);
        $admin = $this->admin();

        $fixedBanner = HomepageBanner::query()->where('is_fixed', true)->firstOrFail();

        $this->actingAs($admin)
            ->deleteJson('/api/homepage-banners/'.$fixedBanner->id)
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        $this->assertDatabaseHas('homepage_banners', ['id' => $fixedBanner->id]);
    }

    #[Test]
    public function homepage_aggregate_includes_homepage_banners_and_reflects_crud_changes(): void
    {
        $this->seed(HomepageBannerSeeder::class);

        $before = $this->getJson('/api/homepage')->assertOk();
        $initialCount = count($before->json('data.homepageBanners') ?? []);

        $admin = $this->admin();

        $createResponse = $this->actingAs($admin)->post('/api/homepage-banners', [
            'title' => 'Popup Banner',
            'description' => 'Popup banner description',
            'sort_order' => 999,
            'is_active' => '1',
            'image' => UploadedFile::fake()->create('popup-banner.png', 85, 'image/png'),
        ])->assertCreated();

        $newId = (int) $createResponse->json('data.id');

        $afterCreate = $this->getJson('/api/homepage')->assertOk();
        $afterCreateBanners = $afterCreate->json('data.homepageBanners') ?? [];
        $this->assertCount($initialCount + 1, $afterCreateBanners);
        $this->assertContains($newId, array_column($afterCreateBanners, 'id'));

        $this->actingAs($admin)
            ->deleteJson('/api/homepage-banners/'.$newId)
            ->assertOk();

        $afterDelete = $this->getJson('/api/homepage')->assertOk();
        $afterDeleteBanners = $afterDelete->json('data.homepageBanners') ?? [];
        $this->assertCount($initialCount, $afterDeleteBanners);
        $this->assertNotContains($newId, array_column($afterDeleteBanners, 'id'));
    }

    #[Test]
    public function homepage_banner_image_endpoint_serves_seeded_file(): void
    {
        $this->seed(HomepageBannerSeeder::class);

        $banner = HomepageBanner::query()->firstOrFail();

        $this->get('/api/homepage-banners/'.$banner->id.'/image')
            ->assertOk()
            ->assertHeader('Cache-Control', 'max-age=86400, public');
    }
}
