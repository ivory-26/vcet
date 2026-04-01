<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Faculty;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class FacultyContentSeeder extends Seeder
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

    /**
     * @var array<string, string>
     */
    private array $imagePathIndex = [];

    /**
     * @var array<string, array<int, array{path: string, basename: string}>>
     */
    private array $departmentImageFiles = [];

    /**
     * @var array<string, string>
     */
    private array $departmentFolderMap = [
        'Artificial Intelligence & Data Science' => 'Artificial Intelligence & Data Science',
        'Civil Engineering' => 'Civil Engineering',
        'Computer Engineering' => 'Computer Engineering',
        'Computer Science & Data Science' => 'Computer Science & Engineering (Data Science)',
        'Electronics & Telecommunication Engineering' => 'Electronics & Telecommunication',
        'First Year Engineering' => 'First Year Engineering',
        'Information Technology' => 'Information Technology',
        'Mechanical Engineering' => 'Mechanical Engineering',
    ];

    public function run(): void
    {
        $this->imagePathIndex = $this->buildImagePathIndex();
        $facultyByDepartment = [];

        foreach ($this->facultyRows() as $row) {
            $fullName = $this->cleanName((string) ($row['fullName'] ?? ''));
            if ($fullName === '') {
                continue;
            }

            $department = $this->normalizeDepartment((string) ($row['department'] ?? ''));
            $designation = trim((string) ($row['designation'] ?? ''));
            $email = strtolower(trim((string) ($row['email'] ?? '')));
            $profileImage = $this->normalizePhotoPath(
                (string) ($row['photo'] ?? ''),
                $fullName,
                $department
            );

            $payload = [
                'profile_image' => $profileImage,
                'basicInfo' => [
                    'fullName' => $fullName,
                    'department' => $department,
                    'designation' => $designation,
                    'email' => $email !== '' ? $email : null,
                    'isActive' => true,
                ],
                'qualifications' => [
                    'highestQualification' => null,
                    'specialization' => null,
                ],
                'experience' => [
                    'teachingExperience' => 0,
                    'industryExperience' => 0,
                ],
                'academic' => [
                    'pgProjects' => null,
                    'researchDomain' => null,
                    'consultancyProjects' => null,
                ],
                'publications' => [
                    'books' => null,
                    'isbn' => null,
                    'patents' => null,
                    'papers' => null,
                ],
                'rolesAndAwards' => [
                    'roles' => null,
                    'awards' => null,
                ],
                'onlineLinks' => [
                    'website' => null,
                    'youtube' => null,
                    'resources' => null,
                ],
                'memberships' => [
                    'details' => null,
                ],
                'is_active' => true,
            ];

            $faculty = $this->findExistingFaculty($email, $fullName, $department);

            if ($faculty) {
                $faculty->update($payload);
            } else {
                $faculty = Faculty::query()->create($payload);
            }

            $facultyByDepartment[$department][] = [
                'id' => $faculty->id,
                'name' => $fullName,
                'designation' => $designation,
                'email' => $email !== '' ? $email : null,
                'profile_image' => $profileImage,
                'is_active' => true,
            ];
        }

        foreach ($facultyByDepartment as $departmentName => $facultyList) {
            $department = Department::query()->where('name', $departmentName)->first();
            if (! $department) {
                continue;
            }

            $content = is_array($department->content) ? $department->content : [];
            $content['faculty'] = $facultyList;
            $department->update(['content' => $content, 'is_active' => true]);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function facultyRows(): array
    {
        $path = __DIR__.DIRECTORY_SEPARATOR.'extracted_faculty.json';

        if (! File::exists($path)) {
            return [];
        }

        $rows = json_decode(File::get($path), true);

        return is_array($rows) ? $rows : [];
    }

    private function cleanName(string $name): string
    {
        return trim(str_replace(['\\\\', '\\'], '', $name));
    }

    private function normalizeDepartment(string $raw): string
    {
        $raw = trim($raw);

        if ($raw === '') {
            return 'General';
        }

        return $this->departmentCodeMap[$raw] ?? $raw;
    }

    private function normalizePhotoPath(string $photo, string $fullName, string $department): ?string
    {
        $photo = trim($photo);

        if ($photo === '') {
            return $this->findImageByNameAndDepartment($fullName, $department);
        }

        $normalized = ltrim(str_replace('\\', '/', $photo), '/');

        // Primary expected source from extracted JSON.
        if (File::exists(public_path($normalized))) {
            return $normalized;
        }

        // Try without leading "images/" in case incoming value is "Images/...".
        $withoutImagesPrefix = preg_replace('/^images\//i', '', $normalized);
        if (is_string($withoutImagesPrefix) && File::exists(public_path('images/'.$withoutImagesPrefix))) {
            return 'images/'.$withoutImagesPrefix;
        }

        $baseName = pathinfo($normalized, PATHINFO_FILENAME);
        $extension = strtolower((string) pathinfo($normalized, PATHINFO_EXTENSION));
        $lookupKey = $this->imageLookupKey($baseName, $extension);

        if (isset($this->imagePathIndex[$lookupKey])) {
            return $this->imagePathIndex[$lookupKey];
        }

        return $this->findImageByNameAndDepartment($fullName, $department);
    }

    /**
     * @return array<string, string>
     */
    private function buildImagePathIndex(): array
    {
        $imagesRoot = public_path('images');
        if (! File::isDirectory($imagesRoot)) {
            return [];
        }

        $index = [];
        $files = File::allFiles($imagesRoot);

        foreach ($files as $file) {
            $relative = str_replace('\\', '/', $file->getRelativePathname());
            $path = 'images/'.$relative;
            $extension = strtolower($file->getExtension());
            $filename = pathinfo($relative, PATHINFO_FILENAME);

            $key = $this->imageLookupKey($filename, $extension);
            if (! isset($index[$key])) {
                $index[$key] = $path;
            }

            $segments = explode('/', $relative);
            if (count($segments) >= 2 && strcasecmp($segments[0], 'Departments') === 0) {
                $departmentFolder = $segments[1];
                $this->departmentImageFiles[$departmentFolder][] = [
                    'path' => $path,
                    'basename' => strtolower($filename),
                ];
            }
        }

        return $index;
    }

    private function imageLookupKey(string $filename, string $extension): string
    {
        $normalizedName = Str::of($filename)
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '')
            ->toString();

        return $normalizedName.'|'.$extension;
    }

    private function findImageByNameAndDepartment(string $fullName, string $department): ?string
    {
        $tokens = $this->nameTokens($fullName);
        if ($tokens === []) {
            return null;
        }

        $folder = $this->departmentFolderMap[$department] ?? null;
        $candidates = [];
        if ($folder && isset($this->departmentImageFiles[$folder])) {
            $candidates = $this->departmentImageFiles[$folder];
        }

        if ($candidates === []) {
            // Fallback to all department images if folder mapping is unavailable.
            $candidates = array_merge(...array_values($this->departmentImageFiles));
        }

        $bestPath = null;
        $bestScore = 0;
        $lastToken = end($tokens);
        $firstToken = $tokens[0] ?? null;

        foreach ($candidates as $candidate) {
            $basename = $this->sanitizeCandidateBaseName($candidate['basename']);
            if ($basename === '') {
                continue;
            }

            $score = 0;
            foreach ($tokens as $index => $token) {
                if ($token !== '' && str_contains($basename, $token)) {
                    $score += 1;
                    if ($token === $lastToken) {
                        $score += 3;
                    }
                    if ($index === 0 && $token === $firstToken) {
                        $score += 2;
                    }
                }
            }

            if (str_contains($candidate['basename'], 'faculty')) {
                $score += 1;
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestPath = $candidate['path'];
            }
        }

        return $bestScore > 0 ? $bestPath : null;
    }

    /**
     * @return array<int, string>
     */
    private function nameTokens(string $fullName): array
    {
        $cleaned = strtolower(trim($fullName));
        $cleaned = preg_replace('/\b(dr|mr|ms|mrs|prof)\.?\b/i', ' ', $cleaned);
        $cleaned = preg_replace('/[^a-z0-9]+/i', ' ', (string) $cleaned);
        $parts = array_values(array_filter(explode(' ', (string) $cleaned), static fn ($p) => strlen($p) > 1));

        return $parts;
    }

    private function sanitizeCandidateBaseName(string $basename): string
    {
        $cleaned = strtolower($basename);
        $cleaned = preg_replace('/\b(faculty|about|infra|infrastructure|newsletter|magazine)\b/i', '', (string) $cleaned);
        $cleaned = preg_replace('/\b(aids|civi|civil|comps|comp|cseds|extc|fe|it|mech)\b/i', '', (string) $cleaned);
        $cleaned = preg_replace('/\b(dr|mr|ms|mrs|prof)\.?\b/i', '', (string) $cleaned);
        $cleaned = preg_replace('/[^a-z0-9]+/i', '', (string) $cleaned);

        return (string) $cleaned;
    }

    private function findExistingFaculty(string $email, string $fullName, string $department): ?Faculty
    {
        if ($email !== '') {
            $byEmail = Faculty::query()->where('basicInfo->email', $email)->first();
            if ($byEmail) {
                return $byEmail;
            }
        }

        return Faculty::query()
            ->where('basicInfo->fullName', $fullName)
            ->where('basicInfo->department', $department)
            ->first();
    }
}
