<?php

namespace Database\Seeders;

use App\Models\PageData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use SplFileInfo;

class ExamPageContentSeeder extends Seeder
{
    private const EXAM_BASE_DIRECTORY = 'pdfs/exam';

    public function run(): void
    {
        $baseDirectory = public_path(self::EXAM_BASE_DIRECTORY);

        PageData::query()->updateOrCreate(
            ['slug' => 'exam'],
            [
                'data' => [
                    'syllabus' => $this->buildSyllabusSections($this->readSectionFiles($baseDirectory, 'syllabus')),
                    'timetable' => $this->buildFlatDocuments($this->readSectionFiles($baseDirectory, 'timetable'), 'timetable'),
                    'questionPapers' => $this->buildFlatDocuments($this->readSectionFiles($baseDirectory, 'question-papers'), 'question-papers'),
                    'samplePapers' => $this->buildFlatDocuments($this->readSectionFiles($baseDirectory, 'sample-papers'), 'sample-papers'),
                    'results' => $this->buildResultSections($this->readSectionFiles($baseDirectory, 'results')),
                    'notices' => $this->buildFlatDocuments($this->readSectionFiles($baseDirectory, 'notices'), 'notices'),
                    'updatedAt' => now()->toIso8601String(),
                ],
            ],
        );
    }

    /**
     * @return array<int, SplFileInfo>
     */
    private function readSectionFiles(string $baseDirectory, string $section): array
    {
        $directory = $baseDirectory.DIRECTORY_SEPARATOR.$section;
        if (! File::isDirectory($directory)) {
            return [];
        }

        return collect(File::files($directory))
            ->filter(fn (SplFileInfo $file): bool => Str::lower($file->getExtension()) === 'pdf')
            ->sortBy(fn (SplFileInfo $file): string => Str::lower($file->getFilename()))
            ->values()
            ->all();
    }

    /**
     * @param  array<int, SplFileInfo>  $files
     * @return array<int, array<string, string|null>>
     */
    private function buildFlatDocuments(array $files, string $section): array
    {
        return array_values(array_map(
            fn (SplFileInfo $file): array => $this->documentFromFile($file, $section),
            $files
        ));
    }

    /**
     * @param  array<int, SplFileInfo>  $files
     * @return array<int, array{department: string, documents: array<int, array<string, string|null>>}>
     */
    private function buildSyllabusSections(array $files): array
    {
        $grouped = [];

        foreach ($files as $file) {
            $department = $this->inferDepartment($file->getFilename()) ?? 'General';
            $grouped[$department][] = $this->documentFromFile($file, 'syllabus');
        }

        ksort($grouped);

        $sections = [];
        foreach ($grouped as $department => $documents) {
            $sections[] = [
                'department' => $department,
                'documents' => array_values($documents),
            ];
        }

        return $sections;
    }

    /**
     * @param  array<int, SplFileInfo>  $files
     * @return array<int, array{title: string, department: string, documents: array<int, array<string, string|null>>}>
     */
    private function buildResultSections(array $files): array
    {
        $grouped = [];

        foreach ($files as $file) {
            $session = $this->inferResultSession($file->getFilename());
            $department = $this->inferDepartment($file->getFilename()) ?? 'General';
            $key = $session.'||'.$department;

            if (! isset($grouped[$key])) {
                $grouped[$key] = [
                    'title' => $session,
                    'department' => $department,
                    'documents' => [],
                ];
            }

            $grouped[$key]['documents'][] = $this->documentFromFile($file, 'results');
        }

        return array_values($grouped);
    }

    /**
     * @return array<string, string|null>
     */
    private function documentFromFile(SplFileInfo $file, string $section): array
    {
        $fileName = $file->getFilename();
        $title = $this->humanizeTitle(pathinfo($fileName, PATHINFO_FILENAME));
        $encodedFileName = rawurlencode($fileName);

        return [
            'title' => $title,
            'description' => $this->descriptionForSection($section),
            'year' => $this->inferAcademicYear($fileName),
            'fileUrl' => '/pdfs/exam/'.$section.'/'.$encodedFileName,
            'fileName' => $fileName,
        ];
    }

    private function descriptionForSection(string $section): string
    {
        return match ($section) {
            'syllabus' => 'University syllabus document',
            'timetable' => 'University exam timetable',
            'question-papers' => 'University question paper',
            'sample-papers' => 'Sample paper document',
            'results' => 'University exam result',
            'notices' => 'Exam notice document',
            default => 'Exam document',
        };
    }

    private function inferAcademicYear(string $fileName): string
    {
        if (preg_match('/(20\d{2})/', $fileName, $matches)) {
            $year = (int) $matches[1];

            return $year.'-'.substr((string) ($year + 1), -2);
        }

        return '2024-25';
    }

    private function inferResultSession(string $fileName): string
    {
        $upper = Str::upper($fileName);

        if (preg_match('/DEC[\- _]?(20\d{2})/', $upper, $matches)) {
            return 'December '.$matches[1];
        }

        if (preg_match('/MAY[\- _]?(20\d{2})/', $upper, $matches)) {
            return 'May '.$matches[1];
        }

        if (preg_match('/AUG[\- _]?(20\d{2})/', $upper, $matches)) {
            return 'August '.$matches[1];
        }

        if (preg_match('/NOV[\- _]?(20\d{2})/', $upper, $matches)) {
            return 'November '.$matches[1];
        }

        if (Str::contains($upper, 'WINTER2021')) {
            return 'December 2021';
        }

        return 'Archived Results';
    }

    private function inferDepartment(string $fileName): ?string
    {
        $upper = Str::upper($fileName);

        return match (true) {
            Str::contains($upper, ['AIDS', 'AI_DS', 'AIML', 'AI_ML']) => 'Artificial Intelligence and Data Science',
            Str::contains($upper, ['CSEDS', 'CSE_DS']) => 'Computer Science and Engineering (Data Science)',
            Str::contains($upper, ['COMP', 'COMPUTER']) => 'Computer Engineering',
            Str::contains($upper, ['CIVIL']) => 'Civil Engineering',
            Str::contains($upper, ['EXTC']) => 'Electronics and Telecommunication Engineering',
            Str::contains($upper, ['INSTRU', 'ICE_']) => 'Instrumentation Engineering',
            Str::contains($upper, ['IT_', '_IT', '-IT-', ' IT ']) => 'Information Technology',
            Str::contains($upper, ['MECH']) => 'Mechanical Engineering',
            Str::contains($upper, ['FE-', 'FIRST-YEAR']) => 'First Year Engineering',
            default => null,
        };
    }

    private function humanizeTitle(string $value): string
    {
        $title = str_replace(['_', '-'], ' ', $value);
        $title = preg_replace('/\s+/', ' ', $title);

        return trim((string) $title);
    }
}
