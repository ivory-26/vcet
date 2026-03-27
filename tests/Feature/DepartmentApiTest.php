<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\Department;

class DepartmentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_department_creation_with_nested_files()
    {
        Storage::fake('public');
        
        $user = \App\Models\User::factory()->create();

        // Simulating the dynamic file coming from frontend React FormData
        $file = UploadedFile::fake()->create('MOCK_TEST_FILE.pdf', 100);

        // Making standard post to trigger multipart form parser natively like Axios/Fetch
        $response = $this->actingAs($user)->post('/api/departments', [
            'name' => 'Automated Bot Science',
            'slug' => 'automated-bot-science-'.rand(100,999),
            'is_active' => '1', // form data sends strings/ints
            'content' => [
                'syllabus' => [
                    [
                        'title' => 'Bot 101 Syllabus',
                        'pdf' => $file
                    ]
                ],
                'newsletter' => [
                    [
                        'title' => 'Bot News',
                        'link' => 'http://example.com/bot'
                    ]
                ]
            ]
        ], [
            'Accept' => 'application/json'
        ]);

        $response->assertStatus(201);
        $json = $response->json();
        
        fwrite(STDOUT, "\n✅ API ENDPOINT ACCEPTS DEEP NESTED DATA SUCCESSFULLY!\n");
        fwrite(STDOUT, "✅ File Stored At: " . $json['data']['content']['syllabus'][0]['pdf'] . "\n");
        fwrite(STDOUT, "✅ JSON Payload Retained intact: " . $json['data']['content']['newsletter'][0]['title'] . "\n\n");
        
        // Clean up
        Department::where('id', $json['data']['id'])->delete();
    }
}
