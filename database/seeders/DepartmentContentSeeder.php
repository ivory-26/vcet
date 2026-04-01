<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DepartmentContentSeeder extends Seeder
{
    /**
     * @var array<string, string>
     */
    private array $departmentCodeMap = [
        'AIDS' => 'Artificial Intelligence & Data Science',
        'Civil' => 'Civil Engineering',
        'ComputerEngg' => 'Computer Engineering',
        'CSDS' => 'Computer Science & Data Science',
        'ENTC' => 'Electronics & Telecommunication Engineering',
        'FE' => 'First Year Engineering',
        'IT' => 'Information Technology',
        'Mech' => 'Mechanical Engineering',
    ];

    public function run(): void
    {
        $departments = $this->departmentNamesFromExtractedFaculty();

        foreach ($departments as $departmentName) {
            Department::query()->updateOrCreate(
                ['slug' => Str::slug($departmentName)],
                [
                    'name' => $departmentName,
                    'is_active' => true,
                    'content' => $this->defaultDepartmentContent($departmentName),
                ],
            );
        }
    }

    /**
     * @return array<int, string>
     */
    private function departmentNamesFromExtractedFaculty(): array
    {
        $path = __DIR__.DIRECTORY_SEPARATOR.'extracted_faculty.json';

        if (! File::exists($path)) {
            return array_values($this->departmentCodeMap);
        }

        $rows = json_decode(File::get($path), true);
        if (! is_array($rows)) {
            return array_values($this->departmentCodeMap);
        }

        $names = array_values($this->departmentCodeMap);
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $raw = trim((string) ($row['department'] ?? ''));
            if ($raw === '') {
                continue;
            }

            $names[] = $this->departmentCodeMap[$raw] ?? $raw;
        }

        $names = array_values(array_unique($names));
        sort($names, SORT_NATURAL | SORT_FLAG_CASE);

        return $names;
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultDepartmentContent(string $departmentName): array
    {
        return [
            'about' => "{$departmentName} department at VCET.",
            'vision' => 'To be a center of excellence in engineering education, research, and innovation.',
            'mission' => [
                'Impart quality technical education with strong fundamentals.',
                'Promote research, innovation, and problem-solving skills.',
                'Build ethical, industry-ready, and socially responsible professionals.',
            ],
            'faculty' => [],
            'toppers' => [],
            'syllabus' => [],
            'newsletter' => [],
            'timetable' => null,
            'dabMembers' => [],
            'mou' => null,
            'patents' => null,
            'pos' => null,
            'peo' => null,
            'pso' => null,
        ];
    }
}
