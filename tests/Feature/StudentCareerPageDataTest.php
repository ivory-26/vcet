<?php

namespace Tests\Feature;

use App\Models\PageData;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class StudentCareerPageDataTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super']);
    }

    public function test_student_career_sections_support_crud_and_upload_pipeline(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/api/pages/student-career/sports-committee', [
            'hInsta' => 'https://instagram.com/vcet_sports',
            'hPdf' => UploadedFile::fake()->create('sports-list.pdf', 64, 'application/pdf'),
            'gallery' => [
                ['img' => UploadedFile::fake()->create('sports.jpg', 64, 'image/jpeg')],
            ],
            'events' => [
                ['title' => 'AVAHAN', 'desc' => 'Sports festival'],
            ],
            'teamYear' => '2025-26',
            'team' => [
                ['pos' => 'Sports Secretary', 'name' => 'Member One'],
            ],
        ])->assertOk()->assertJsonPath('status', 'success');

        $public = $this->getJson('/api/pages/student-career/sports-committee')
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $pdfPath = (string) data_get($public->json('data'), 'hPdf');
        $imgPath = (string) data_get($public->json('data'), 'gallery.0.img');

        $this->assertStringStartsWith('/pdfs/StudentLife/Sports Committee/', $pdfPath);
        $this->assertStringStartsWith('/images/StudentLife/Sports Committee/', $imgPath);
        $this->assertFileExists(public_path(ltrim($pdfPath, '/')));
        $this->assertFileExists(public_path(ltrim($imgPath, '/')));

        $this->actingAs($admin)
            ->deleteJson('/api/pages/student-career/sports-committee')
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('page_data', ['slug' => 'student-career/sports-committee']);
        $this->assertFileDoesNotExist(public_path(ltrim($pdfPath, '/')));
        $this->assertFileDoesNotExist(public_path(ltrim($imgPath, '/')));
    }

    public function test_seeded_student_career_content_is_visible_publicly(): void
    {
        $this->seed(\Database\Seeders\StudentCareerPageContentSeeder::class);

        $this->getJson('/api/pages/student-career/career-at-vcet')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.slug', 'career-at-vcet');

        $this->assertDatabaseHas('page_data', ['slug' => 'student-career/career-at-vcet']);
    }

    public function test_student_career_faculty_image_upload_is_persisted_on_fimg_key(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/api/pages/student-career/airnova', [
            'fName' => 'Prof. Sample',
            'fMail' => 'sample@vcet.edu.in',
            'fPhone' => '9999999999',
            'fImg' => UploadedFile::fake()->create('advisor.jpg', 64, 'image/jpeg'),
        ])->assertOk()->assertJsonPath('status', 'success');

        $public = $this->getJson('/api/pages/student-career/airnova')
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $fImgPath = (string) data_get($public->json('data'), 'fImg');
        $this->assertStringStartsWith('/images/StudentLife/Airnova/', $fImgPath);
        $this->assertFileExists(public_path(ltrim($fImgPath, '/')));
    }
}
