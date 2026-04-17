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
     * @var array<string, bool>
     */
    private array $assignedImagePaths = [];

    /**
     * @var array<string, array<string, mixed>>
     */
    private array $detailedProfilesByEmail = [];

    /**
     * @var array<string, array<string, mixed>>
     */
    private array $detailedProfilesByNameDepartment = [];

    /**
     * @var array<string, array<string, mixed>>
     */
    private array $legacyProfilesByEmail = [];

    /**
     * @var array<string, array<string, mixed>>
     */
    private array $legacyProfilesByNameDepartment = [];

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

    /**
     * @var array<string, string>
     */
    private array $manualImageOverrides = [
        // Artificial Intelligence & Data Science
        'msneharaut' => 'images/Departments/Artificial Intelligence & Data Science/aidsfacultyMs.Neha-Gharat.jpg',

        // Civil Engineering
        'drajaysudhirradkecivilhod' => 'images/Departments/Civil Engineering/civi-faculty-ajayradhke.jpg',
        'mrjaydeepchaugale' => 'images/Departments/Civil Engineering/civi-faculty-Jaydeep-Chougale.jpg',
        'msaishwarayanair' => 'images/Departments/Civil Engineering/civi-faculty-Ashwariya-Anil.jpg',

        // Computer Engineering
        'mratharvadesai' => 'images/Departments/Computer Engineering/facultycompsAtharva.jpeg',
        'mrsridharsubramanian' => 'images/Departments/Computer Engineering/facultycompsSridhar.jpeg',
        'msawantikasharma' => 'images/Departments/Computer Engineering/facultycompsAwantika-pic.jpeg',
        'msbrinalcolaco' => 'images/Departments/Computer Engineering/facultycompsBrinal.jpeg',
        'msjoycelemos' => 'images/Departments/Computer Engineering/facultycompsJoyce.jpg',
        'msmanalipayghan' => 'images/Departments/Computer Engineering/Ms.facultycompsManali.jpg',
        'msshilpajaiswal' => 'images/Departments/Computer Engineering/facultycompsShilpa-J.jpeg',
        'msswatisaigonkar' => 'images/Departments/Computer Engineering/facultycompsSwati-Varma.jpg',
        'msvanashreegaikwad' => 'images/Departments/Computer Engineering/facultycompsvanashree.jpg',
        'msvinalwaghela' => 'images/Departments/Computer Engineering/facultycompsVinal-photo.jpeg',

        // Computer Science & Data Science
        'mrichhanshujaiswal' => 'images/Departments/Computer Science & Engineering (Data Science)/csedsfacultyMr.Ichhanshu-Jaiswal.png',
        'msleenaraut' => 'images/Departments/Computer Science & Engineering (Data Science)/csedsfacultyLeena.jpeg',
        'msodiliagonsalves' => 'images/Departments/Computer Science & Engineering (Data Science)/csedsfacultyOdilliya-.jpeg',
        'mskrantigule' => 'images/Departments/Computer Science & Engineering (Data Science)/csedsfacultyMrs.-Kranti-Gule.jpg',
        'msbhavikajoshi' => 'images/Departments/Computer Science & Engineering (Data Science)/csedsfacultyBhavika.Joshi_.jpg',
        'msshtalcheke' => 'images/Departments/Computer Science & Engineering (Data Science)/csedsfacultyShital.Cheke_.jpg',
        'msshitalcheke' => 'images/Departments/Computer Science & Engineering (Data Science)/csedsfacultyShital.Cheke_.jpg',

        // Electronics & Telecommunication Engineering
        'mssampadapimpale' => 'images/Departments/Electronics & Telecommunication/extc-faculty-Ms.Sampada.jpg',

        // First Year Engineering
        'msdeepikapanchal' => 'images/Departments/First Year Engineering/fe-faculty-Ms.Deepika.jpg',
        'msanahitapereira' => 'images/Departments/First Year Engineering/fe-faculty-Ms.Anahita.jpg',
        'mspraizafalcao' => 'images/Departments/First Year Engineering/fe-faculty-Praiza-image.jpg',

        // Cross-department retained mappings from old site where department folder image is not available
        'mssweetypatil' => 'images/Departments/Artificial Intelligence & Data Science/aidsfacultyMs.Sweety-Patil.jpg',

        // Information Technology
        'msjessicafalcao' => 'images/Departments/Information Technology/inftfacultyJessica.Falcao.jpg',

        // MMS (MBA)
        'drshitalnishankpatil' => 'images/Departments/MMS(MBA)/About/MMS Faculty/Dr._Shital_Nishank_Patil.png',
        'mrscandidaallangomes' => 'images/Departments/MMS(MBA)/About/MMS Faculty/Mrs._Candida_Allan_Gomes.jpg',
        'mrsheleenamiltonalphanso' => 'images/Departments/MMS(MBA)/About/MMS Faculty/Mrs._Heleena_Milton_Alphanso.jpg',
        'msshrutiarekar' => 'images/Departments/MMS(MBA)/About/MMS Faculty/Ms._Shruti_Arekar.jpg',

        // Other exact-name matches available outside dept folders
        'mrpraffullapatil' => 'images/Departments/MMS(MBA)/Training And Placement/Placement/Placement Cell/Placement_Placement_Cell_-_Mr.Prafulla_Patil.jpeg',
        'mspritivairagi' => 'images/Departments/MMS(MBA)/About/MMS Faculty/Ms_PRITI_VAIRAGI.jpg',
    ];

    public function run(): void
    {
        $this->imagePathIndex = $this->buildImagePathIndex();
        $this->assignedImagePaths = [];
        $this->buildDetailedProfileIndex();
        $this->buildLegacyProfileIndex();
        $facultyByDepartment = [];

        foreach ($this->facultyRows() as $row) {
            $fullName = $this->cleanName((string) ($row['fullName'] ?? ''));
            if ($fullName === '') {
                continue;
            }

            $department = $this->normalizeDepartment((string) ($row['department'] ?? ''));
            $designation = trim((string) ($row['designation'] ?? ''));
            $email = strtolower(trim((string) ($row['email'] ?? '')));
            $detailedProfile = $this->findDetailedProfile($fullName, $email, $department);
            $sections = $this->buildSectionsFromDetailedProfile($detailedProfile);
            $legacyProfile = $this->findLegacyProfile($fullName, $email, $department);
            $sections = $this->mergeSectionsWithLegacyProfile($sections, $legacyProfile);
            $profileImage = $this->normalizePhotoPath(
                (string) ($row['photo'] ?? ''),
                $fullName,
                $department,
                $email,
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
                'qualifications' => $sections['qualifications'],
                'experience' => $sections['experience'],
                'academic' => $sections['academic'],
                'publications' => $sections['publications'],
                'rolesAndAwards' => $sections['rolesAndAwards'],
                'onlineLinks' => $sections['onlineLinks'],
                'memberships' => $sections['memberships'],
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

    private function normalizePhotoPath(string $photo, string $fullName, string $department, string $email): ?string
    {
        $photo = trim($photo);

        $manualOverride = $this->manualImageOverride($fullName, $email);
        if ($manualOverride !== null) {
            return $manualOverride;
        }

        if ($photo === '') {
            return $this->findImageByNameAndDepartment($fullName, $department);
        }

        $normalized = ltrim(str_replace('\\', '/', $photo), '/');

        // Primary expected source from extracted JSON.
        if (File::exists(public_path($normalized))) {
            $reserved = $this->reserveImagePath($normalized);
            if ($reserved !== null) {
                return $reserved;
            }
        }

        // Try without leading "images/" in case incoming value is "Images/...".
        $withoutImagesPrefix = preg_replace('/^images\//i', '', $normalized);
        if (is_string($withoutImagesPrefix) && File::exists(public_path('images/'.$withoutImagesPrefix))) {
            $reserved = $this->reserveImagePath('images/'.$withoutImagesPrefix);
            if ($reserved !== null) {
                return $reserved;
            }
        }

        $baseName = pathinfo($normalized, PATHINFO_FILENAME);
        $extension = strtolower((string) pathinfo($normalized, PATHINFO_EXTENSION));
        $lookupKey = $this->imageLookupKey($baseName, $extension);

        if (isset($this->imagePathIndex[$lookupKey])) {
            $reserved = $this->reserveImagePath($this->imagePathIndex[$lookupKey]);
            if ($reserved !== null) {
                return $reserved;
            }
        }

        return $this->findImageByNameAndDepartment($fullName, $department);
    }

    private function reserveImagePath(?string $path): ?string
    {
        if (! is_string($path) || $path === '') {
            return null;
        }

        if (! File::exists(public_path($path))) {
            return null;
        }

        if (isset($this->assignedImagePaths[$path])) {
            return null;
        }

        $this->assignedImagePaths[$path] = true;

        return $path;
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
        $minimumScore = max(8, count($tokens) * 3);
        $departmentCandidates = ($folder && isset($this->departmentImageFiles[$folder]))
            ? $this->departmentImageFiles[$folder]
            : [];

        $bestDepartment = $this->selectBestUnassignedCandidate($departmentCandidates, $tokens, $minimumScore);
        if ($bestDepartment !== null) {
            return $bestDepartment;
        }

        return null;
    }

    /**
     * @param  array<int, array{path: string, basename: string}>  $candidates
     * @param  array<int, string>  $tokens
     */
    private function selectBestUnassignedCandidate(array $candidates, array $tokens, int $minimumScore): ?string
    {
        if ($candidates === []) {
            return null;
        }

        $ranked = [];
        foreach ($candidates as $candidate) {
            $analysis = $this->analyzeCandidateMatch($candidate['basename'], $tokens);
            if ($analysis['score'] < $minimumScore || ! $analysis['hasLastToken']) {
                continue;
            }

            $ranked[] = [
                'path' => $candidate['path'],
                'score' => $analysis['score'],
                'matchedTokenCount' => $analysis['matchedTokenCount'],
            ];
        }

        usort($ranked, static function (array $left, array $right): int {
            if ($left['score'] !== $right['score']) {
                return $right['score'] <=> $left['score'];
            }

            if ($left['matchedTokenCount'] !== $right['matchedTokenCount']) {
                return $right['matchedTokenCount'] <=> $left['matchedTokenCount'];
            }

            return strcmp((string) $left['path'], (string) $right['path']);
        });

        foreach ($ranked as $candidate) {
            $reserved = $this->reserveImagePath((string) $candidate['path']);
            if ($reserved !== null) {
                return $reserved;
            }
        }

        return null;
    }

    /**
     * @param  array<int, string>  $tokens
     * @return array{score: int, matchedTokenCount: int, hasLastToken: bool}
     */
    private function analyzeCandidateMatch(string $candidateBasename, array $tokens): array
    {
        $basename = $this->sanitizeCandidateBaseName($candidateBasename);
        if ($basename === '') {
            return [
                'score' => 0,
                'matchedTokenCount' => 0,
                'hasLastToken' => false,
            ];
        }

        $lastToken = $tokens[count($tokens) - 1] ?? '';
        $fullNameJoined = implode('', $tokens);
        $matchedTokenCount = 0;
        foreach ($tokens as $token) {
            if ($token !== '' && str_contains($basename, $token)) {
                $matchedTokenCount++;
            }
        }

        $hasLastToken = $lastToken !== '' && str_contains($basename, $lastToken);
        $hasFirstToken = isset($tokens[0]) && $tokens[0] !== '' && str_contains($basename, $tokens[0]);
        $hasFullName = $fullNameJoined !== '' && str_contains($basename, $fullNameJoined);

        $score = $matchedTokenCount * 3;
        if ($hasLastToken) {
            $score += 8;
        }
        if ($hasFirstToken) {
            $score += 2;
        }
        if ($hasFullName) {
            $score += 12;
        }
        if (str_contains(strtolower($candidateBasename), 'faculty')) {
            $score += 1;
        }

        return [
            'score' => $score,
            'matchedTokenCount' => $matchedTokenCount,
            'hasLastToken' => $hasLastToken,
        ];
    }

    /**
     * @return array<int, array{path: string, basename: string}>
     */
    private function allDepartmentImageCandidates(): array
    {
        if ($this->departmentImageFiles === []) {
            return [];
        }

        return array_merge(...array_values($this->departmentImageFiles));
    }

    private function manualImageOverride(string $fullName, string $email): ?string
    {
        $normalizedName = Str::of($fullName)
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '')
            ->toString();

        if ($normalizedName !== '' && isset($this->manualImageOverrides[$normalizedName])) {
            return $this->reserveImagePath($this->manualImageOverrides[$normalizedName]);
        }

        $normalizedEmail = strtolower(trim($email));
        if ($normalizedEmail !== '' && str_contains($normalizedEmail, '@')) {
            $emailLocal = Str::before($normalizedEmail, '@');
            $emailKey = Str::of($emailLocal)
                ->replaceMatches('/[^a-z0-9]+/', '')
                ->toString();

            if ($emailKey !== '' && isset($this->manualImageOverrides[$emailKey])) {
                return $this->reserveImagePath($this->manualImageOverrides[$emailKey]);
            }
        }

        return null;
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

    private function buildDetailedProfileIndex(): void
    {
        $this->detailedProfilesByEmail = [];
        $this->detailedProfilesByNameDepartment = [];

        foreach ($this->detailedProfileRows() as $row) {
            if (! is_array($row)) {
                continue;
            }

            $fullName = (string) data_get($row, 'basicInfo.fullName', '');
            $department = $this->normalizeDepartment((string) data_get($row, 'basicInfo.department', ''));
            $email = strtolower(trim((string) data_get($row, 'basicInfo.email', '')));

            $nameKey = $this->normalizedNameKey($fullName);
            if ($nameKey !== '' && $department !== '') {
                $this->detailedProfilesByNameDepartment[$nameKey.'|'.$department] = $row;
            }

            if ($email !== '') {
                $this->detailedProfilesByEmail[$email] = $row;
            }
        }
    }

    private function buildLegacyProfileIndex(): void
    {
        $this->legacyProfilesByEmail = [];
        $this->legacyProfilesByNameDepartment = [];

        foreach ($this->legacyProfileRows() as $row) {
            if (! is_array($row)) {
                continue;
            }

            $fullName = (string) data_get($row, 'name', '');
            $department = $this->normalizeDepartment((string) data_get($row, 'department', ''));
            $email = $this->firstLegacyEmail((string) data_get($row, 'email', ''));

            $nameKey = $this->normalizedNameKey($fullName);
            if ($nameKey !== '' && $department !== '') {
                $this->legacyProfilesByNameDepartment[$nameKey.'|'.$department] = $row;
            }

            if ($email !== '') {
                $this->legacyProfilesByEmail[$email] = $row;
            }
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function legacyProfileRows(): array
    {
        $path = base_path('../vcet.edu.in/report/old-site-faculty-scrape.json');
        if (! File::exists($path)) {
            return [];
        }

        $payload = json_decode(File::get($path), true);
        $profiles = data_get($payload, 'profiles');

        return is_array($profiles) ? $profiles : [];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function detailedProfileRows(): array
    {
        $path = __DIR__.DIRECTORY_SEPARATOR.'scraped_full_faculty.json';

        if (! File::exists($path)) {
            return [];
        }

        $rows = json_decode(File::get($path), true);

        return is_array($rows) ? $rows : [];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function findDetailedProfile(string $fullName, string $email, string $department): ?array
    {
        $emailKey = strtolower(trim($email));
        if ($emailKey !== '' && isset($this->detailedProfilesByEmail[$emailKey])) {
            return $this->detailedProfilesByEmail[$emailKey];
        }

        $nameKey = $this->normalizedNameKey($fullName);
        $deptKey = $this->normalizeDepartment($department);
        $composite = $nameKey.'|'.$deptKey;

        if ($nameKey !== '' && $deptKey !== '' && isset($this->detailedProfilesByNameDepartment[$composite])) {
            return $this->detailedProfilesByNameDepartment[$composite];
        }

        return null;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function findLegacyProfile(string $fullName, string $email, string $department): ?array
    {
        $emailKey = $this->firstLegacyEmail($email);
        if ($emailKey !== '' && isset($this->legacyProfilesByEmail[$emailKey])) {
            return $this->legacyProfilesByEmail[$emailKey];
        }

        $nameKey = $this->normalizedNameKey($fullName);
        $deptKey = $this->normalizeDepartment($department);
        $composite = $nameKey.'|'.$deptKey;

        if ($nameKey !== '' && $deptKey !== '' && isset($this->legacyProfilesByNameDepartment[$composite])) {
            return $this->legacyProfilesByNameDepartment[$composite];
        }

        return null;
    }

    /**
     * @param  array<string, mixed>|null  $profile
     * @return array<string, array<string, mixed>>
     */
    private function buildSectionsFromDetailedProfile(?array $profile): array
    {
        $highestQualification = $this->normalizedText(data_get($profile, 'qualifications.highestQualification'));
        $specialization = $this->normalizedText(data_get($profile, 'qualifications.specialization'));

        $teachingRaw = data_get($profile, 'experience.teachingExperience');
        $industryRaw = data_get($profile, 'experience.industryExperience');

        $teachingYears = $this->numericValue($teachingRaw);
        $industryYears = max(
            $this->numericValue($industryRaw),
            $this->industryFromTeaching((string) ($teachingRaw ?? ''))
        );

        $booksRaw = $this->normalizedText(data_get($profile, 'publications.books'));
        $patentsRaw = $this->normalizedText(data_get($profile, 'publications.patents'));
        $papersRaw = $this->normalizedText(data_get($profile, 'publications.papers'));

        return [
            'qualifications' => [
                'highestQualification' => $highestQualification,
                'specialization' => $specialization,
            ],
            'experience' => [
                'teachingExperience' => $teachingYears,
                'industryExperience' => $industryYears,
                'teachingYears' => $teachingYears,
                'industryYears' => $industryYears,
                'totalPapers' => $this->numericValue($papersRaw),
                'totalBooks' => $this->numericValue($booksRaw),
                'totalPatents' => $this->numericValue($patentsRaw),
            ],
            'academic' => [
                'pgProjects' => $this->normalizedText(data_get($profile, 'academic.pgProjects')),
                'researchDomain' => $this->normalizedText(data_get($profile, 'academic.researchDomain')),
                'consultancyProjects' => $this->normalizedText(data_get($profile, 'academic.consultancyProjects')),
            ],
            'publications' => [
                'books' => $booksRaw,
                'isbn' => $this->normalizedText(data_get($profile, 'publications.isbn')),
                'patents' => $patentsRaw,
                'papers' => $papersRaw,
            ],
            'rolesAndAwards' => [
                'roles' => $this->normalizedText(data_get($profile, 'rolesAndAwards.roles')),
                'awards' => $this->normalizedText(data_get($profile, 'rolesAndAwards.awards')),
            ],
            'onlineLinks' => [
                'website' => $this->normalizedText(data_get($profile, 'onlineLinks.website')),
                'youtube' => $this->normalizedText(data_get($profile, 'onlineLinks.youtube')),
                'resources' => $this->normalizedText(data_get($profile, 'onlineLinks.resources')),
            ],
            'memberships' => [
                'details' => $this->normalizedText(data_get($profile, 'memberships.details')),
            ],
        ];
    }

    /**
     * @param  array<string, array<string, mixed>>  $sections
     * @param  array<string, mixed>|null  $legacyProfile
     * @return array<string, array<string, mixed>>
     */
    private function mergeSectionsWithLegacyProfile(array $sections, ?array $legacyProfile): array
    {
        if ($legacyProfile === null) {
            return $sections;
        }

        $legacyQualification = $this->normalizedText(data_get($legacyProfile, 'qualification'));
        $legacyExperience = $this->normalizedText(data_get($legacyProfile, 'experience'));

        if ($this->isEmptyValue(data_get($sections, 'qualifications.highestQualification')) && $legacyQualification !== null) {
            $sections['qualifications']['highestQualification'] = $legacyQualification;
        }

        if ((float) data_get($sections, 'experience.teachingExperience', 0) <= 0 && $legacyExperience !== null) {
            $teachingYears = $this->numericValue($legacyExperience);
            $industryYears = $this->industryFromTeaching($legacyExperience);

            $sections['experience']['teachingExperience'] = $teachingYears;
            $sections['experience']['teachingYears'] = $teachingYears;

            if ((float) data_get($sections, 'experience.industryExperience', 0) <= 0 && $industryYears > 0) {
                $sections['experience']['industryExperience'] = $industryYears;
                $sections['experience']['industryYears'] = $industryYears;
            }
        }

        $legacyWebsite = $this->normalizedText(data_get($legacyProfile, 'extras.onlineLinks.website'));
        $legacyYoutube = $this->normalizedText(data_get($legacyProfile, 'extras.onlineLinks.youtube'));
        $legacyResources = $this->normalizedText(data_get($legacyProfile, 'extras.onlineLinks.resources'));
        $legacyMembership = $this->normalizedText(data_get($legacyProfile, 'extras.memberships'));
        $legacyRoles = $this->normalizedText(data_get($legacyProfile, 'extras.roles'));
        $legacyAwards = $this->normalizedText(data_get($legacyProfile, 'extras.awards'));

        if ($this->isEmptyValue(data_get($sections, 'onlineLinks.website')) && $legacyWebsite !== null) {
            $sections['onlineLinks']['website'] = $legacyWebsite;
        }

        if ($this->isEmptyValue(data_get($sections, 'onlineLinks.youtube')) && $legacyYoutube !== null) {
            $sections['onlineLinks']['youtube'] = $legacyYoutube;
        }

        if ($this->isEmptyValue(data_get($sections, 'onlineLinks.resources')) && $legacyResources !== null) {
            $sections['onlineLinks']['resources'] = $legacyResources;
        }

        if ($this->isEmptyValue(data_get($sections, 'memberships.details')) && $legacyMembership !== null) {
            $sections['memberships']['details'] = $legacyMembership;
        }

        if ($this->isEmptyValue(data_get($sections, 'rolesAndAwards.roles')) && $legacyRoles !== null) {
            $sections['rolesAndAwards']['roles'] = $legacyRoles;
        }

        if ($this->isEmptyValue(data_get($sections, 'rolesAndAwards.awards')) && $legacyAwards !== null) {
            $sections['rolesAndAwards']['awards'] = $legacyAwards;
        }

        return $sections;
    }

    private function normalizedNameKey(string $name): string
    {
        $name = strtolower(trim($name));
        $name = (string) preg_replace('/\b(dr|mr|mrs|ms|prof)\.?\b/i', ' ', $name);
        $name = (string) preg_replace('/[^a-z0-9]+/i', '', $name);

        return trim($name);
    }

    /**
     * @param  mixed  $value
     */
    private function normalizedText($value): ?string
    {
        if (! is_scalar($value)) {
            return null;
        }

        $text = trim((string) $value);
        $text = preg_replace('/\s+/', ' ', $text);
        $text = is_string($text) ? trim($text) : '';

        if ($text !== '') {
            $lower = strtolower($text);
            if (in_array($lower, ['null', 'n/a', 'na', 'nil', '-', '--'], true)) {
                return null;
            }
        }

        return $text === '' ? null : $text;
    }

    /**
     * @param  mixed  $value
     */
    private function isEmptyValue($value): bool
    {
        $text = $this->normalizedText($value);

        return $text === null;
    }

    private function firstLegacyEmail(string $raw): string
    {
        $candidates = preg_split('/\s*[,;\/]\s*|\s+/', strtolower(trim($raw))) ?: [];
        foreach ($candidates as $candidate) {
            if ($candidate !== '' && filter_var($candidate, FILTER_VALIDATE_EMAIL)) {
                return $candidate;
            }
        }

        return '';
    }

    /**
     * @param  mixed  $value
     */
    private function numericValue($value): float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }

        if (is_string($value) && preg_match('/(\d+(?:\.\d+)?)/', $value, $matches) === 1) {
            return (float) $matches[1];
        }

        return 0.0;
    }

    private function industryFromTeaching(string $teachingRaw): float
    {
        if ($teachingRaw === '') {
            return 0.0;
        }

        if (preg_match('/\+\s*(\d+(?:\.\d+)?)\s*(?:years?|yrs?)\s*\(?industry/i', $teachingRaw, $matches) === 1) {
            return (float) $matches[1];
        }

        if (preg_match('/(\d+(?:\.\d+)?)\s*(?:years?|yrs?)\s*industry/i', $teachingRaw, $matches) === 1) {
            return (float) $matches[1];
        }

        return 0.0;
    }
}
