<?php

namespace Tests\Feature;

use App\Models\PageData;
use Database\Seeders\ExamPageContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamPageContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ExamPageContentSeeder::class);
    }

    public function test_exam_overview_section_is_seeded(): void
    {
        $pageData = PageData::where('slug', 'exam/overview')->first();

        $this->assertNotNull($pageData);
        $this->assertIsArray($pageData->data);
        $this->assertEquals('overview', $pageData->data['slug']);
        $this->assertEquals('Examination Overview', $pageData->data['name']);
        $this->assertArrayHasKey('contactInfo', $pageData->data);
        $this->assertArrayHasKey('keyResponsibilities', $pageData->data);
        $this->assertEquals('Prof. Vishal Pande', $pageData->data['contactInfo']['incharge']);
        $this->assertCount(4, $pageData->data['keyResponsibilities']);
    }

    public function test_exam_schedule_section_is_seeded(): void
    {
        $pageData = PageData::where('slug', 'exam/schedule')->first();

        $this->assertNotNull($pageData);
        $this->assertIsArray($pageData->data);
        $this->assertEquals('schedule', $pageData->data['slug']);
        $this->assertEquals('Examination Schedule', $pageData->data['name']);
        $this->assertArrayHasKey('timetables', $pageData->data);
        $this->assertArrayHasKey('importantDates', $pageData->data);
        $this->assertCount(4, $pageData->data['timetables']);
        $this->assertCount(5, $pageData->data['importantDates']);
        $this->assertEquals('Even Semester 2025-26', $pageData->data['currentSemester']);
    }

    public function test_exam_rules_section_is_seeded(): void
    {
        $pageData = PageData::where('slug', 'exam/rules')->first();

        $this->assertNotNull($pageData);
        $this->assertIsArray($pageData->data);
        $this->assertEquals('rules', $pageData->data['slug']);
        $this->assertEquals('Examination Rules & Regulations', $pageData->data['name']);
        $this->assertArrayHasKey('ruleCategories', $pageData->data);
        $this->assertCount(4, $pageData->data['ruleCategories']);

        // Check first category
        $this->assertEquals('Eligibility Criteria', $pageData->data['ruleCategories'][0]['category']);
        $this->assertCount(4, $pageData->data['ruleCategories'][0]['rules']);

        // Check that attendance rule exists
        $attendanceRule = collect($pageData->data['ruleCategories'][0]['rules'])
            ->firstWhere('title', 'Attendance Requirement');
        $this->assertNotNull($attendanceRule);
        $this->assertStringContainsString('75%', $attendanceRule['description']);
    }

    public function test_exam_forms_section_is_seeded(): void
    {
        $pageData = PageData::where('slug', 'exam/forms')->first();

        $this->assertNotNull($pageData);
        $this->assertIsArray($pageData->data);
        $this->assertEquals('forms', $pageData->data['slug']);
        $this->assertEquals('Examination Forms & Applications', $pageData->data['name']);
        $this->assertArrayHasKey('formCategories', $pageData->data);
        $this->assertArrayHasKey('generalInstructions', $pageData->data);
        $this->assertCount(3, $pageData->data['formCategories']);

        // Check form categories
        $semesterForms = $pageData->data['formCategories'][0];
        $this->assertEquals('Semester Examination Forms', $semesterForms['category']);
        $this->assertCount(3, $semesterForms['forms']);

        // Check general instructions
        $this->assertIsArray($pageData->data['generalInstructions']);
        $this->assertGreaterThan(0, count($pageData->data['generalInstructions']));
    }

    public function test_exam_faq_section_is_seeded(): void
    {
        $pageData = PageData::where('slug', 'exam/faq')->first();

        $this->assertNotNull($pageData);
        $this->assertIsArray($pageData->data);
        $this->assertEquals('faq', $pageData->data['slug']);
        $this->assertEquals('Frequently Asked Questions', $pageData->data['name']);
        $this->assertArrayHasKey('faqCategories', $pageData->data);
        $this->assertCount(4, $pageData->data['faqCategories']);

        // Check first FAQ category
        $generalFAQ = $pageData->data['faqCategories'][0];
        $this->assertEquals('General Examination Queries', $generalFAQ['category']);
        $this->assertCount(4, $generalFAQ['questions']);

        // Check question structure
        $firstQuestion = $generalFAQ['questions'][0];
        $this->assertArrayHasKey('question', $firstQuestion);
        $this->assertArrayHasKey('answer', $firstQuestion);
        $this->assertArrayHasKey('displayOrder', $firstQuestion);
        $this->assertArrayHasKey('isActive', $firstQuestion);
    }

    public function test_exam_resources_section_is_seeded(): void
    {
        $pageData = PageData::where('slug', 'exam/resources')->first();

        $this->assertNotNull($pageData);
        $this->assertIsArray($pageData->data);
        $this->assertEquals('resources', $pageData->data['slug']);
        $this->assertEquals('Examination Resources & Links', $pageData->data['name']);
        $this->assertArrayHasKey('externalLinks', $pageData->data);
        $this->assertArrayHasKey('downloadableResources', $pageData->data);
        $this->assertCount(3, $pageData->data['externalLinks']);
        $this->assertCount(4, $pageData->data['downloadableResources']);

        // Check external links structure
        $universityPortals = $pageData->data['externalLinks'][0];
        $this->assertEquals('University Portals', $universityPortals['category']);
        $this->assertCount(4, $universityPortals['links']);
    }

    public function test_all_exam_sections_have_required_fields(): void
    {
        $examSlugs = [
            'exam/overview',
            'exam/schedule',
            'exam/rules',
            'exam/forms',
            'exam/faq',
            'exam/resources',
        ];

        foreach ($examSlugs as $slug) {
            $pageData = PageData::where('slug', $slug)->first();

            $this->assertNotNull($pageData, "Page data for {$slug} should exist");
            $this->assertArrayHasKey('slug', $pageData->data);
            $this->assertArrayHasKey('name', $pageData->data);
            $this->assertArrayHasKey('description', $pageData->data);
            $this->assertArrayHasKey('updatedAt', $pageData->data);
        }
    }

    public function test_exam_data_has_proper_display_order(): void
    {
        $pageData = PageData::where('slug', 'exam/overview')->first();

        foreach ($pageData->data['keyResponsibilities'] as $index => $item) {
            $this->assertArrayHasKey('displayOrder', $item);
            $this->assertIsInt($item['displayOrder']);
            $this->assertEquals($index + 1, $item['displayOrder']);
        }
    }

    public function test_exam_data_has_is_active_flags(): void
    {
        $pageData = PageData::where('slug', 'exam/schedule')->first();

        foreach ($pageData->data['timetables'] as $timetable) {
            $this->assertArrayHasKey('isActive', $timetable);
            $this->assertIsBool($timetable['isActive']);
            $this->assertTrue($timetable['isActive']);
        }
    }

    public function test_exam_api_endpoint_returns_exam_data(): void
    {
        $response = $this->getJson('/api/pages/exam/overview');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'slug',
                    'name',
                    'description',
                    'intro',
                    'contactInfo',
                    'keyResponsibilities',
                    'updatedAt',
                ],
            ]);
    }

    public function test_exam_schedule_api_returns_timetables(): void
    {
        $response = $this->getJson('/api/pages/exam/schedule');

        $response->assertStatus(200)
            ->assertJsonPath('data.currentSemester', 'Even Semester 2025-26')
            ->assertJsonPath('data.academicYear', '2025-26')
            ->assertJsonCount(4, 'data.timetables')
            ->assertJsonCount(5, 'data.importantDates');
    }

    public function test_exam_rules_api_returns_all_categories(): void
    {
        $response = $this->getJson('/api/pages/exam/rules');

        $response->assertStatus(200)
            ->assertJsonCount(4, 'data.ruleCategories');

        $categories = $response->json('data.ruleCategories');
        $this->assertEquals('Eligibility Criteria', $categories[0]['category']);
        $this->assertEquals('Examination Conduct', $categories[1]['category']);
        $this->assertEquals('Unfair Means & Malpractice', $categories[2]['category']);
        $this->assertEquals('Result & Revaluation', $categories[3]['category']);
    }

    public function test_exam_forms_api_returns_all_form_categories(): void
    {
        $response = $this->getJson('/api/pages/exam/forms');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data.formCategories')
            ->assertJsonStructure([
                'data' => [
                    'formCategories' => [
                        '*' => [
                            'category',
                            'description',
                            'displayOrder',
                            'isActive',
                            'forms',
                        ],
                    ],
                    'generalInstructions',
                ],
            ]);
    }

    public function test_exam_faq_api_returns_all_questions(): void
    {
        $response = $this->getJson('/api/pages/exam/faq');

        $response->assertStatus(200)
            ->assertJsonCount(4, 'data.faqCategories');

        $faqCategories = $response->json('data.faqCategories');
        foreach ($faqCategories as $category) {
            $this->assertArrayHasKey('category', $category);
            $this->assertArrayHasKey('questions', $category);
            $this->assertGreaterThan(0, count($category['questions']));
        }
    }

    public function test_exam_resources_api_returns_links_and_downloads(): void
    {
        $response = $this->getJson('/api/pages/exam/resources');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data.externalLinks')
            ->assertJsonCount(4, 'data.downloadableResources');

        $links = $response->json('data.externalLinks');
        $this->assertEquals('University Portals', $links[0]['category']);
        $this->assertEquals('Syllabi & Curricula', $links[1]['category']);
        $this->assertEquals('Regulations & Ordinances', $links[2]['category']);
    }

    public function test_seeder_can_be_run_multiple_times(): void
    {
        // Run seeder again
        $this->seed(ExamPageContentSeeder::class);

        // Check data still exists and is correct
        $pageData = PageData::where('slug', 'exam/overview')->first();
        $this->assertNotNull($pageData);
        $this->assertEquals('Examination Overview', $pageData->data['name']);

        // Ensure we don't have duplicates
        $count = PageData::where('slug', 'LIKE', 'exam/%')->count();
        $this->assertEquals(6, $count);
    }
}
