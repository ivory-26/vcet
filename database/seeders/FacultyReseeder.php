<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faculty;
use App\Models\Department;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class FacultyReseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(__DIR__ . '/extracted_faculty.json');
        $faculties = json_decode($json, true);

        // Map frontend dept names to backend IDs/Slugs if necessary
        // First we make sure departments exist
        $deptMap = [
            'AIDS' => 'Artificial Intelligence & Data Science',
            'CSDS' => 'Computer Science & Data Science',
            'Civil' => 'Civil Engineering',
            'ComputerEngg' => 'Computer Engineering',
            'ENTC' => 'Electronics & Telecommunication',
            'FE' => 'First Year Engineering',
            'IT' => 'Information Technology',
            'Mech' => 'Mechanical Engineering',
        ];

        foreach ($deptMap as $key => $name) {
            Department::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true, 'content' => []]
            );
        }

        foreach ($faculties as $fac) {
            $fullName = str_replace('\\', '', $fac['fullName']); // Fix escaping issues like D\'mello
            
            $faculty = Faculty::create([
                'profile_image' => $fac['photo'] ? str_replace('Images/', 'departments/', $fac['photo']) : null, // Store path if needed depending on storage handling
                'basicInfo' => [
                    'fullName' => $fullName,
                    'designation' => $fac['designation'],
                    'email' => $fac['email'],
                ],
                'qualifications' => [],
                'experience' => [],
                'academic' => [],
                'publications' => [],
                'rolesAndAwards' => [],
                'onlineLinks' => [],
                'memberships' => [],
                'is_active' => true,
            ]);

            // If departments have relation or just want json:
            $deptName = $deptMap[$fac['department']] ?? $fac['department'];
            $department = Department::where('slug', Str::slug($deptName))->first();
            
            if ($department) {
                $content = $department->content ?? [];
                if (!isset($content['faculty_ids'])) {
                    $content['faculty_ids'] = [];
                }
                $content['faculty_ids'][] = $faculty->id;
                $department->content = $content;
                $department->save();
            }
        }

        $this->command->info('Successfully seeded ' . count($faculties) . ' faculty members.');
    }
}
