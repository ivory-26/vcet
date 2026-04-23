<?php

namespace App\Http\Controllers;

use App\Http\Traits\InteractsWithPublicApiCache;
use App\Models\PageData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageDataController extends Controller
{
    use InteractsWithPublicApiCache;

    private const RESEARCH_SECTION_FOLDERS = [
        'research-intro' => 'Introduction',
        'funded-research' => 'Funded Research',
        'publications' => 'Publications',
        'patents' => 'Patents',
        'consultancy' => 'Consultancy Projects',
        'research-facility' => 'Research Facility',
        'research-conventions' => 'Research Conventions',
        'research-policy' => 'Research Policy',
        'iic' => 'IIC',
        'nirf' => 'NIRF',
        'downloads' => 'Downloads',
    ];

    private const FACILITIES_SECTION_FOLDERS = [
        'central-computing' => 'Central Computing',
        'counselling-cell' => 'Counselling Cell',
        'differently-abled' => 'Differently Abled Facilities',
        'health-facilities' => 'Health Facilities',
        'ladies-common-room' => 'Ladies Common Room',
        'library' => 'Library',
        'sports-gymkhana' => 'Sports & Gymkhana',
    ];

    private const STUDENT_CAREER_SECTION_FOLDERS = [
        'cultural-committee' => 'Cultural Committee',
        'sports-committee' => 'Sports Committee',
        'literati' => 'Literati',
        'nss' => 'NSS',
        'ebsb' => 'EBSB',
        'ieee' => 'IEEE',
        'csi' => 'CSI',
        'iete' => 'IETE',
        'ishrae' => 'ISHRAE',
        'vmea' => 'VMEA',
        'hackathon-events' => 'Hackathon Events',
        'nsdc' => 'NSDC',
        'igbc' => 'IGBC',
        'centurion' => 'Centurion',
        'airnova' => 'Airnova',
        'emechto' => 'Emechto',
        'external-projects' => 'External Projects',
        'career-at-vcet' => 'Career At VCET',
        'training' => 'Training',
        'placement' => 'Placement',
        'e-cell' => 'E Cell',
        'iiic' => 'IIIC',
    ];

    private const COMMITTEES_SECTION_FOLDERS = [
        'cdc' => 'College Development Committee',
        'iqac' => 'IQAC',
        'anti-ragging' => 'Anti Ragging Committee',
        'grievance' => 'Grievance Redressal Committee',
        'sgrc' => 'Student Grievance Redressal Committee',
        'sc-st' => 'SC ST Committee',
        'icc' => 'Internal Complaint Committee',
        'equal-opportunity' => 'Equal Opportunity Cell',
        'sedg' => 'SEDG Cell',
    ];

    /**
     * Mapping of section slugs to existing folder names in public/images/About Us/
     * These folders already exist and should be used instead of creating new ones.
     */
    private const ABOUT_SECTION_FOLDERS = [
        'overview' => 'About VCET',
        'president-desk' => 'President_s Desk',
        'principal-desk' => 'Principal_sDesk',
        'governing-council' => 'governing Council',
        'org-structure' => 'Organizational Structure',
        'administration' => 'Adiminsitration',
        'strategic-plan' => 'Strategic Plan',
        'code-of-conduct' => 'Code of Conduct',
    ];

    private const FOOTER_SECTION_FOLDERS = [
        'audited-statement' => 'AuditedStatement',
    ];

    public function getPageData(Request $request, string $slug): JsonResponse
    {
        return $this->publicCachedJson("pages.{$slug}", function () use ($slug): array {
            $pageData = PageData::where('slug', $slug)->first();

            if (! $pageData) {
                return [
                    'status' => 'success',
                    'data' => [],
                ];
            }

            return [
                'status' => 'success',
                'data' => $pageData->data,
            ];
        }, $request);
    }

    public function updatePageData(Request $request, string $slug): JsonResponse
    {
        $payload = $request->all();
        unset($payload['_token'], $payload['_method']);
        $isExamPage = $slug === 'exam';
        $uploadedManagedPaths = [];
        $aboutSection = null;
        $researchSection = null;
        $facilitiesSection = null;
        $footerSection = null;
        $studentCareerSection = null;
        $committeesSection = null;
        $existingExamData = null;
        $existingAboutData = null;
        $existingResearchData = null;
        $existingFacilitiesData = null;
        $existingFooterData = null;
        $existingStudentCareerData = null;
        $existingCommitteesData = null;

        if ($isExamPage) {
            $existingRecord = PageData::query()->where('slug', $slug)->first();
            $existingExamData = is_array($existingRecord?->data) ? $existingRecord->data : null;
        } elseif (Str::startsWith($slug, 'about/')) {
            $aboutSection = Str::after($slug, 'about/');
            $existingRecord = PageData::query()->where('slug', $slug)->first();
            $existingAboutData = is_array($existingRecord?->data) ? $existingRecord->data : null;
        } elseif (Str::startsWith($slug, 'research/')) {
            $researchSection = Str::after($slug, 'research/');
            $existingRecord = PageData::query()->where('slug', $slug)->first();
            $existingResearchData = is_array($existingRecord?->data) ? $existingRecord->data : null;
        } elseif (Str::startsWith($slug, 'facilities/')) {
            $facilitiesSection = Str::after($slug, 'facilities/');
            $existingRecord = PageData::query()->where('slug', $slug)->first();
            $existingFacilitiesData = is_array($existingRecord?->data) ? $existingRecord->data : null;
        } elseif (Str::startsWith($slug, 'footer/')) {
            $footerSection = Str::after($slug, 'footer/');
            $existingRecord = PageData::query()->where('slug', $slug)->first();
            $existingFooterData = is_array($existingRecord?->data) ? $existingRecord->data : null;
        } elseif (Str::startsWith($slug, 'student-career/')) {
            $studentCareerSection = Str::after($slug, 'student-career/');
            $existingRecord = PageData::query()->where('slug', $slug)->first();
            $existingStudentCareerData = is_array($existingRecord?->data) ? $existingRecord->data : null;
        } elseif (Str::startsWith($slug, 'committees/')) {
            $committeesSection = Str::after($slug, 'committees/');
            $existingRecord = PageData::query()->where('slug', $slug)->first();
            $existingCommitteesData = is_array($existingRecord?->data) ? $existingRecord->data : null;
        }

        try {
            if ($isExamPage) {
                $data = $this->processAndStoreExamFiles($payload, [], $uploadedManagedPaths);
                $data = $this->normalizeExamPayload($data);
            } elseif ($aboutSection !== null) {
                $data = $this->processAndStoreFiles($payload, "pages/{$slug}", $aboutSection, $uploadedManagedPaths);
                $this->validateAboutPayload($request->replace($data), $aboutSection);
                $data = $this->normalizeAboutPayload($aboutSection, $data);
            } elseif ($researchSection !== null) {
                $data = $this->processAndStoreResearchFiles($payload, $researchSection, $uploadedManagedPaths);
                $this->validateResearchPayload($request->replace($data), $researchSection);
                $data = $this->normalizeResearchPayload($researchSection, $data);
            } elseif ($facilitiesSection !== null) {
                $data = $this->processAndStoreFacilitiesFiles($payload, $facilitiesSection, $uploadedManagedPaths);
                $this->validateFacilitiesPayload($request->replace($data), $facilitiesSection);
                $data = $this->normalizeFacilitiesPayload($facilitiesSection, $data);
            } elseif ($footerSection !== null) {
                $data = $this->processAndStoreFooterFiles($payload, $footerSection, $uploadedManagedPaths);
            } elseif (isset($studentCareerSection)) {
                $data = $this->processAndStoreStudentCareerFiles($payload, $studentCareerSection, $uploadedManagedPaths);
                $this->validateStudentCareerPayload($request->replace($data), $studentCareerSection);
                $data = $this->normalizeStudentCareerPayload($studentCareerSection, $data);
            } elseif (isset($committeesSection)) {
                $data = $this->processAndStoreCommitteesFiles($payload, $committeesSection, $uploadedManagedPaths);
                $this->validateCommitteesPayload($request->replace($data), $committeesSection);
                $data = $this->normalizeCommitteesPayload($committeesSection, $data);
            } else {
                $data = $this->processAndStoreFiles($payload, "pages/{$slug}", null, $uploadedManagedPaths);
            }
        } catch (\Throwable $exception) {
            $this->deletePublicFiles($uploadedManagedPaths);
            throw $exception;
        }

        $pageData = PageData::updateOrCreate(
            ['slug' => $slug],
            ['data' => $data]
        );
        $this->bustPublicApiCache();

        if ($isExamPage) {
            $this->deleteObsoleteExamFiles($existingExamData, $data);
        } elseif ($aboutSection !== null) {
            $this->deleteObsoleteAboutFiles($existingAboutData, $data);
        } elseif ($researchSection !== null) {
            $this->deleteObsoleteResearchFiles($existingResearchData, $data);
        } elseif ($facilitiesSection !== null) {
            $this->deleteObsoleteFacilitiesFiles($existingFacilitiesData, $data);
        } elseif ($footerSection !== null) {
            $this->deleteObsoleteFooterFiles($existingFooterData, $data);
        } elseif (isset($studentCareerSection)) {
            $this->deleteObsoleteStudentCareerFiles($existingStudentCareerData, $data);
        } elseif (isset($committeesSection)) {
            $this->deleteObsoleteCommitteesFiles($existingCommitteesData, $data);
        }

        return response()->json([
            'status' => 'success',
            'data' => $pageData->data,
        ]);
    }

    public function destroyPageData(string $slug): JsonResponse
    {
        $existing = PageData::query()->where('slug', $slug)->first();

        if ($existing !== null) {
            if (Str::startsWith($slug, 'about/')) {
                $this->deleteAboutFilesFromPayload($existing->data);
            } elseif ($slug === 'exam') {
                $this->deleteExamFilesFromPayload($existing->data);
            } elseif (Str::startsWith($slug, 'research/')) {
                $this->deleteResearchFilesFromPayload($existing->data);
            } elseif (Str::startsWith($slug, 'facilities/')) {
                $this->deleteFacilitiesFilesFromPayload($existing->data);
            } elseif (Str::startsWith($slug, 'footer/')) {
                $this->deleteFooterFilesFromPayload($existing->data);
            } elseif (Str::startsWith($slug, 'student-career/')) {
                $this->deleteStudentCareerFilesFromPayload($existing->data);
            } elseif (Str::startsWith($slug, 'committees/')) {
                $this->deleteCommitteesFilesFromPayload($existing->data);
            }

            $existing->delete();
        }
        $this->bustPublicApiCache();

        return response()->json([
            'status' => 'success',
            'message' => 'Page section deleted successfully.',
        ]);
    }

    public function getAboutData(string $slug): JsonResponse
    {
        return $this->getPageData(request(), $this->toAboutSlug($slug));
    }

    public function updateAboutData(Request $request, string $slug): JsonResponse
    {
        return $this->updatePageData($request, $this->toAboutSlug($slug));
    }

    public function destroyAboutData(string $slug): JsonResponse
    {
        $fullSlug = $this->toAboutSlug($slug);
        $existing = PageData::query()->where('slug', $fullSlug)->first();

        if ($existing !== null) {
            $this->deleteAboutFilesFromPayload($existing->data);
            $existing->delete();
        }
        $this->bustPublicApiCache();

        return response()->json([
            'status' => 'success',
            'message' => 'About section deleted successfully.',
        ]);
    }

    private function processAndStoreFiles(array $data, string $folderPath, ?string $aboutSection = null, array &$uploadedManagedPaths = []): array
    {
        foreach ($data as $key => &$value) {
            if (is_array($value)) {
                $value = $this->processAndStoreFiles($value, $folderPath, $aboutSection, $uploadedManagedPaths);
            } elseif ($value instanceof UploadedFile) {
                if ($aboutSection !== null) {
                    $stored = $this->storeAboutUpload($value, $aboutSection, $uploadedManagedPaths);
                    $value = $stored['url'];

                    if ($this->isPdfFile($value)) {
                        $data['fileName'] = $stored['name'];
                    }
                } else {
                    $originalName = pathinfo($value->getClientOriginalName(), PATHINFO_FILENAME);
                    $safeName = Str::slug($originalName) ?: 'file';
                    $fileName = $safeName.'-'.substr(Str::uuid(), 0, 8).'.'.$value->getClientOriginalExtension();
                    $path = $value->storeAs($folderPath, $fileName, 'public');

                    $value = [
                        'url' => '/storage/'.$path,
                        'name' => $value->getClientOriginalName(),
                    ];
                }
            }
        }
        unset($value);

        foreach ($data as $key => &$value) {
            if (
                $aboutSection !== null
                && $this->isFileUrlKey((string) $key)
                && is_string($value)
                && $this->isPdfFile($value)
            ) {
                $data['fileName'] = $data['fileName'] ?? basename($value);
            } elseif (is_array($value) && isset($value['file']) && is_array($value['file']) && isset($value['file']['url'])) {
                $value['fileUrl'] = $value['file']['url'];
                $value['fileName'] = $value['file']['name'];
                unset($value['file']);
            }
        }
        unset($value);

        return $data;
    }

    private function storeAboutUpload(UploadedFile $file, string $section, array &$uploadedManagedPaths = []): array
    {
        $isPdf = $this->isPdfUpload($file);

        // Get the existing folder name from the mapping, or fallback to normalized section name
        $folderName = self::ABOUT_SECTION_FOLDERS[$section] ?? $section;

        if ($isPdf) {
            // PDFs go to pdfs/About Us/{folder}/
            $relativeDirectory = "pdfs/About Us/{$folderName}";
        } else {
            // Images go to images/About Us/{folder}/
            $relativeDirectory = "images/About Us/{$folderName}";
        }

        $absoluteDirectory = public_path($relativeDirectory);
        File::ensureDirectoryExists($absoluteDirectory);

        $extension = strtolower($file->getClientOriginalExtension() ?: ($isPdf ? 'pdf' : 'bin'));
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeName = Str::slug($originalName) ?: 'file';
        $storedName = $safeName.'-'.substr(Str::uuid(), 0, 8).'.'.$extension;
        $file->move($absoluteDirectory, $storedName);

        $url = '/'.$relativeDirectory.'/'.$storedName;
        $uploadedManagedPaths[] = $url;

        return [
            'url' => $url,
            'name' => $file->getClientOriginalName(),
        ];
    }

    private function isPdfUpload(UploadedFile $file): bool
    {
        $mime = strtolower((string) $file->getMimeType());
        $extension = strtolower((string) $file->getClientOriginalExtension());

        return $mime === 'application/pdf' || $extension === 'pdf';
    }

    private function isPdfFile(string $path): bool
    {
        return Str::endsWith(Str::lower($path), '.pdf');
    }

    private function isFileUrlKey(string $key): bool
    {
        $normalized = Str::lower($key);

        return $normalized === 'fileurl' || $normalized === 'file_url' || $normalized === 'file';
    }

    private function isPdfUrlKey(string $key): bool
    {
        $normalized = Str::lower($key);

        return $this->isFileUrlKey($key)
            || Str::contains($normalized, 'pdf')
            || Str::endsWith($normalized, 'document')
            || Str::endsWith($normalized, 'doc')
            || Str::endsWith($normalized, 'brochure');
    }

    private function deleteObsoleteAboutFiles(?array $oldData, array $newData): void
    {
        $oldPaths = $this->extractAboutManagedFilePaths($oldData);
        $newPaths = $this->extractAboutManagedFilePaths($newData);
        $obsolete = array_values(array_diff($oldPaths, $newPaths));

        $this->deletePublicFiles($obsolete);
    }

    private function deleteAboutFilesFromPayload(?array $payload): void
    {
        $paths = $this->extractAboutManagedFilePaths($payload);
        $this->deletePublicFiles($paths);
    }

    /**
     * @return array<int, string>
     */
    private function extractAboutManagedFilePaths(mixed $value): array
    {
        if ($value === null) {
            return [];
        }

        if (is_string($value)) {
            $path = parse_url($value, PHP_URL_PATH);
            $candidate = is_string($path) && $path !== '' ? $path : $value;
            $normalized = '/'.ltrim(str_replace('\\', '/', $candidate), '/');

            // Match both old paths (images/about-us/, pdfs/about-us/)
            // and new paths (images/About Us/, pdfs/About Us/)
            if (Str::startsWith($normalized, ['/images/about-us/', '/pdfs/about-us/', '/images/About Us/', '/pdfs/About Us/'])) {
                return [$normalized];
            }

            return [];
        }

        if (is_array($value)) {
            $collected = [];
            foreach ($value as $entry) {
                $collected = array_merge($collected, $this->extractAboutManagedFilePaths($entry));
            }

            return array_values(array_unique($collected));
        }

        return [];
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function deletePublicFiles(array $paths): void
    {
        foreach ($paths as $path) {
            $fullPath = public_path(ltrim($path, '/'));

            if (! File::exists($fullPath)) {
                continue;
            }

            File::delete($fullPath);
        }
    }

    private function toAboutSlug(string $slug): string
    {
        return 'about/'.ltrim($slug, '/');
    }

    private function processAndStoreResearchFiles(array $data, string $researchSection, array &$uploadedManagedPaths = []): array
    {
        foreach ($data as $key => &$value) {
            if (is_array($value)) {
                $value = $this->processAndStoreResearchFiles($value, $researchSection, $uploadedManagedPaths);

                continue;
            }

            if (! $value instanceof UploadedFile) {
                continue;
            }

            $stored = $this->storeResearchUpload($value, $researchSection, $uploadedManagedPaths);

            if ($this->isPdfFile($stored['url'])) {
                $data['fileUrl'] = $stored['url'];
                $data['fileName'] = $stored['name'];
            } else {
                $data['imageUrl'] = $stored['url'];
            }

            $value = null;
        }
        unset($value);

        if (array_key_exists('file', $data) && $data['file'] === null) {
            unset($data['file']);
        }

        return $data;
    }

    private function storeResearchUpload(UploadedFile $file, string $section, array &$uploadedManagedPaths = []): array
    {
        $isPdf = $this->isPdfUpload($file);
        $folderName = self::RESEARCH_SECTION_FOLDERS[$section] ?? Str::title(str_replace('-', ' ', $section));
        $relativeDirectory = ($isPdf ? 'pdfs/Research/' : 'images/Research/').$folderName;
        $absoluteDirectory = public_path($relativeDirectory);

        File::ensureDirectoryExists($absoluteDirectory);

        $extension = strtolower($file->getClientOriginalExtension() ?: ($isPdf ? 'pdf' : 'bin'));
        $storedName = Str::uuid().'.'.$extension;
        $file->move($absoluteDirectory, $storedName);

        $url = '/'.$relativeDirectory.'/'.$storedName;
        $uploadedManagedPaths[] = $url;

        return [
            'url' => $url,
            'name' => $file->getClientOriginalName(),
        ];
    }

    private function processAndStoreFacilitiesFiles(array $data, string $facilitiesSection, array &$uploadedManagedPaths = []): array
    {
        foreach ($data as $key => &$value) {
            if (is_array($value)) {
                $value = $this->processAndStoreFacilitiesFiles($value, $facilitiesSection, $uploadedManagedPaths);

                continue;
            }

            if (! $value instanceof UploadedFile) {
                continue;
            }

            $stored = $this->storeFacilitiesUpload($value, $facilitiesSection, $uploadedManagedPaths);
            $normalizedKey = Str::lower((string) $key);

            if ($this->isPdfFile($stored['url'])) {
                if (in_array($normalizedKey, ['file', 'file_url'], true)) {
                    $data['fileUrl'] = $stored['url'];
                    $value = null;
                } elseif ($this->isPdfUrlKey((string) $key)) {
                    $value = $stored['url'];
                } else {
                    $data['fileUrl'] = $stored['url'];
                    $value = null;
                }
                $data['fileName'] = $stored['name'];
            } else {
                if (in_array($normalizedKey, ['image', 'imageurl'], true)) {
                    $value = $stored['url'];
                } else {
                    $data['imageUrl'] = $stored['url'];
                    $value = null;
                }
            }
        }
        unset($value);

        if (array_key_exists('file', $data) && $data['file'] === null) {
            unset($data['file']);
        }

        return $data;
    }

    private function storeFacilitiesUpload(UploadedFile $file, string $section, array &$uploadedManagedPaths = []): array
    {
        $isPdf = $this->isPdfUpload($file);
        $folderName = self::FACILITIES_SECTION_FOLDERS[$section] ?? Str::title(str_replace('-', ' ', $section));
        $relativeDirectory = ($isPdf ? 'pdfs/Facilities/' : 'images/Facilities/').$folderName;
        $absoluteDirectory = public_path($relativeDirectory);

        File::ensureDirectoryExists($absoluteDirectory);

        $extension = strtolower($file->getClientOriginalExtension() ?: ($isPdf ? 'pdf' : 'bin'));
        $storedName = Str::uuid().'.'.$extension;
        $file->move($absoluteDirectory, $storedName);

        $url = '/'.$relativeDirectory.'/'.$storedName;
        $uploadedManagedPaths[] = $url;

        return [
            'url' => $url,
            'name' => $file->getClientOriginalName(),
        ];
    }

    private function deleteObsoleteResearchFiles(?array $oldData, array $newData): void
    {
        $oldPaths = $this->extractResearchManagedFilePaths($oldData);
        $newPaths = $this->extractResearchManagedFilePaths($newData);
        $obsolete = array_values(array_diff($oldPaths, $newPaths));

        $this->deletePublicFiles($obsolete);
    }

    private function deleteResearchFilesFromPayload(?array $payload): void
    {
        $paths = $this->extractResearchManagedFilePaths($payload);
        $this->deletePublicFiles($paths);
    }

    private function deleteObsoleteFacilitiesFiles(?array $oldData, array $newData): void
    {
        $oldPaths = $this->extractFacilitiesManagedFilePaths($oldData);
        $newPaths = $this->extractFacilitiesManagedFilePaths($newData);
        $obsolete = array_values(array_diff($oldPaths, $newPaths));

        $this->deletePublicFiles($obsolete);
    }

    private function deleteFacilitiesFilesFromPayload(?array $payload): void
    {
        $paths = $this->extractFacilitiesManagedFilePaths($payload);
        $this->deletePublicFiles($paths);
    }

    /**
     * @return array<int, string>
     */
    private function extractResearchManagedFilePaths(mixed $value): array
    {
        if ($value === null) {
            return [];
        }

        if (is_string($value)) {
            $path = parse_url($value, PHP_URL_PATH);
            $candidate = is_string($path) && $path !== '' ? $path : $value;
            $normalized = '/'.ltrim(str_replace('\\', '/', $candidate), '/');

            if (Str::startsWith($normalized, ['/images/Research/', '/pdfs/Research/'])) {
                return [$normalized];
            }

            return [];
        }

        if (is_array($value)) {
            $collected = [];
            foreach ($value as $entry) {
                $collected = array_merge($collected, $this->extractResearchManagedFilePaths($entry));
            }

            return array_values(array_unique($collected));
        }

        return [];
    }

    /**
     * @return array<int, string>
     */
    private function extractFacilitiesManagedFilePaths(mixed $value): array
    {
        if ($value === null) {
            return [];
        }

        if (is_string($value)) {
            $path = parse_url($value, PHP_URL_PATH);
            $candidate = is_string($path) && $path !== '' ? $path : $value;
            $normalized = '/'.ltrim(str_replace('\\', '/', $candidate), '/');

            if (Str::startsWith($normalized, ['/images/Facilities/', '/pdfs/Facilities/'])) {
                return [$normalized];
            }

            return [];
        }

        if (is_array($value)) {
            $collected = [];
            foreach ($value as $entry) {
                $collected = array_merge($collected, $this->extractFacilitiesManagedFilePaths($entry));
            }

            return array_values(array_unique($collected));
        }

        return [];
    }

    private function validateResearchPayload(Request $request, string $section): void
    {
        $request->validate(match ($section) {
            'research-intro' => [
                'hubCards' => ['required', 'array', 'size:4'],
                'hubCards.*.title' => ['required', 'string', 'max:32'],
                'hubCards.*.description' => ['required', 'string', 'max:150'],
                'objectives' => ['required', 'array', 'max:6'],
                'objectives.*' => ['required', 'string', 'max:150'],
                'phdPursuing' => ['required', 'array', 'max:10'],
                'phdPursuing.*.department' => ['required', 'string', 'max:36'],
                'phdPursuing.*.count' => ['required', 'integer', 'min:0'],
                'phdHolders' => ['required', 'array', 'max:10'],
                'phdHolders.*.department' => ['required', 'string', 'max:36'],
                'phdHolders.*.count' => ['required', 'integer', 'min:0'],
                'dean' => ['required', 'array'],
                'dean.name' => ['required', 'string', 'max:40'],
                'dean.designation' => ['required', 'string', 'max:60'],
                'dean.researchInterest' => ['required', 'string', 'max:140'],
                'quickLinks' => ['required', 'array', 'size:6'],
                'quickLinks.*.label' => ['required', 'string', 'max:26'],
                'quickLinks.*.url' => ['nullable', 'string', 'max:280'],
            ],
            'funded-research' => [
                'funding' => ['required', 'array', 'max:10'],
                'funding.*.year' => ['required', 'string', 'max:9'],
                'funding.*.amount' => ['required', 'string', 'max:6'],
                'fundingReport' => ['required', 'array'],
                'fundingReport.label' => ['nullable', 'string', 'max:40'],
                'fundingReport.url' => ['nullable', 'string', 'max:280'],
                'fundingReport.fileUrl' => ['nullable', 'string', 'max:280'],
            ],
            'publications' => [
                'books' => ['required', 'array', 'max:8'],
                'books.*.year' => ['required', 'string', 'max:9'],
                'books.*.count' => ['required', 'string', 'max:3'],
                'journals' => ['required', 'array', 'max:6'],
                'journals.*.year' => ['required', 'string', 'size:4'],
                'journals.*.journalCount' => ['required', 'string', 'max:3'],
                'journals.*.conferenceCount' => ['required', 'string', 'max:3'],
                'publicationPdfs' => ['required', 'array', 'size:3'],
                'publicationPdfs.*.label' => ['required', 'string', 'max:50'],
                'publicationPdfs.*.url' => ['nullable', 'string', 'max:280'],
                'publicationPdfs.*.fileUrl' => ['nullable', 'string', 'max:280'],
            ],
            'patents' => [
                'patents' => ['required', 'array', 'max:20'],
                'patents.*.names' => ['required', 'string', 'max:90'],
                'patents.*.department' => ['required', 'string', 'max:60'],
                'patents.*.title' => ['required', 'string', 'max:120'],
                'patents.*.office' => ['required', 'string', 'max:45'],
                'patents.*.year' => ['required', 'string', 'size:4'],
                'patents.*.appNo' => ['required', 'string', 'max:30'],
                'patents.*.status' => ['required', 'string', 'max:40'],
                'patentYears' => ['nullable', 'array', 'max:6'],
                'patentYears.*' => ['required', 'string', 'size:4'],
            ],
            'consultancy' => [
                'consultancyRevenue' => ['required', 'array', 'max:10'],
                'consultancyRevenue.*.year' => ['required', 'string', 'max:7'],
                'consultancyRevenue.*.value' => ['required', 'string', 'max:5'],
                'consultancyRevenue.*.note' => ['nullable', Rule::in(['', 'Peak', 'Lowest'])],
                'consultancyReport' => ['required', 'array'],
                'consultancyReport.label' => ['nullable', 'string', 'max:40'],
                'consultancyReport.url' => ['nullable', 'string', 'max:280'],
                'consultancyReport.fileUrl' => ['nullable', 'string', 'max:280'],
                'industryPartners' => ['required', 'array', 'max:9'],
                'industryPartners.*.name' => ['required', 'string', 'max:42'],
                'industryPartners.*.tagline' => ['required', 'string', 'max:70'],
                'industryPartners.*.description' => ['required', 'string', 'max:180'],
                'industryPartners.*.tags' => ['nullable', 'array', 'max:3'],
                'industryPartners.*.tags.*' => ['required', 'string', 'max:20'],
                'industryPartners.*.imageUrl' => ['nullable', 'string', 'max:280'],
            ],
            'research-facility' => [
                'facilities' => ['required', 'array', 'max:6'],
                'facilities.*.title' => ['nullable', 'string', 'max:80'],
                'facilities.*.description' => ['nullable', 'string', 'max:280'],
                'facilities.*.imageUrl' => ['nullable', 'string', 'max:280'],
            ],
            'iic' => [
                'iicAchievementsDetailed' => ['required', 'array', 'max:4'],
                'iicAchievementsDetailed.*.title' => ['required', 'string', 'max:40'],
                'iicAchievementsDetailed.*.imageUrl' => ['nullable', 'string', 'max:280'],
                'iicGalleryDetailed' => ['required', 'array', 'max:12'],
                'iicGalleryDetailed.*.label' => ['required', 'string', 'max:24'],
                'iicGalleryDetailed.*.imageUrl' => ['nullable', 'string', 'max:280'],
                'iicCommitteeGroups' => ['required', 'array'],
                'iicCommitteeGroups.staff' => ['nullable', 'array', 'max:12'],
                'iicCommitteeGroups.expert' => ['nullable', 'array', 'max:8'],
                'iicCommitteeGroups.support' => ['nullable', 'array', 'max:6'],
                'iicCommitteeGroups.student' => ['nullable', 'array', 'max:12'],
                'iicCommitteeGroups.*.*.left' => ['required', 'string', 'max:100'],
                // Committee rows can include long member lists (seeded "General Members" values exceed 220 chars).
                'iicCommitteeGroups.*.*.right' => ['required', 'string', 'max:2000'],
                'iicReportsDetailed' => ['required', 'array', 'max:4'],
                'iicReportsDetailed.*.label' => ['required', 'string', 'max:20'],
                'iicReportsDetailed.*.url' => ['nullable', 'string', 'max:280'],
                'iicReportsDetailed.*.fileUrl' => ['nullable', 'string', 'max:280'],
            ],
            'nirf' => [
                'nirfCards' => ['required', 'array', 'max:6'],
                'nirfCards.*.title' => ['required', 'string', 'max:70'],
                'nirfCards.*.year' => ['required', 'string', 'size:4'],
                'nirfCards.*.note' => ['required', 'string', 'max:45'],
                'nirfCards.*.url' => ['nullable', 'string', 'max:280'],
                'nirfCards.*.fileUrl' => ['nullable', 'string', 'max:280'],
            ],
            'downloads' => [
                'topButtons' => ['required', 'array', 'max:4'],
                'topButtons.*.label' => ['required', 'string', 'max:60'],
                'topButtons.*.url' => ['required', 'string', 'max:280'],
                'leftLinks' => ['required', 'array', 'max:6'],
                'leftLinks.*.label' => ['required', 'string', 'max:70'],
                'leftLinks.*.url' => ['required', 'string', 'max:280'],
                'rightLinks' => ['required', 'array', 'max:6'],
                'rightLinks.*.label' => ['required', 'string', 'max:70'],
                'rightLinks.*.url' => ['required', 'string', 'max:280'],
            ],
            'research-conventions', 'research-policy' => [
                'documents' => ['required', 'array', 'max:12'],
                'documents.*.title' => ['required', 'string', 'max:90'],
                'documents.*.fileUrl' => ['nullable', 'string', 'max:280'],
                'documents.*.url' => ['nullable', 'string', 'max:280'],
            ],
            default => [
                'slug' => [
                    Rule::in(array_keys(self::RESEARCH_SECTION_FOLDERS)),
                ],
            ],
        });
    }

    private function normalizeResearchPayload(string $section, array $data): array
    {
        $normalized = $data;
        $normalized['slug'] = $section;
        $normalized['updatedAt'] = now()->toIso8601String();

        $normalizeLinks = static fn (array $rows, int $max): array => array_values(array_map(
            static fn (array $row): array => [
                'label' => (string) ($row['label'] ?? $row['title'] ?? ''),
                'url' => (string) ($row['url'] ?? ''),
                'fileUrl' => isset($row['fileUrl']) ? (string) $row['fileUrl'] : null,
                'fileName' => isset($row['fileName']) ? (string) $row['fileName'] : null,
            ],
            array_slice($rows, 0, $max)
        ));

        if ($section === 'research-intro') {
            $hubCards = array_slice(is_array($normalized['hubCards'] ?? null) ? $normalized['hubCards'] : [], 0, 4);
            while (count($hubCards) < 4) {
                $hubCards[] = ['title' => '', 'description' => ''];
            }

            $quickLinks = $normalizeLinks(is_array($normalized['quickLinks'] ?? null) ? $normalized['quickLinks'] : [], 6);
            while (count($quickLinks) < 6) {
                $quickLinks[] = ['label' => '', 'url' => '', 'fileUrl' => null, 'fileName' => null];
            }

            $normalized['hubCards'] = array_values(array_map(
                static fn (array $row): array => [
                    'title' => (string) ($row['title'] ?? ''),
                    'description' => (string) ($row['description'] ?? ''),
                ],
                $hubCards
            ));
            $normalized['objectives'] = array_values(array_slice(
                array_map(static fn (mixed $item): string => trim((string) $item), is_array($normalized['objectives'] ?? null) ? $normalized['objectives'] : []),
                0,
                6
            ));
            $normalized['phdPursuing'] = array_values(array_map(
                static fn (array $row): array => [
                    'department' => (string) ($row['department'] ?? ''),
                    'count' => (int) ($row['count'] ?? 0),
                ],
                array_slice(is_array($normalized['phdPursuing'] ?? null) ? $normalized['phdPursuing'] : [], 0, 10)
            ));
            $normalized['phdHolders'] = array_values(array_map(
                static fn (array $row): array => [
                    'department' => (string) ($row['department'] ?? ''),
                    'count' => (int) ($row['count'] ?? 0),
                ],
                array_slice(is_array($normalized['phdHolders'] ?? null) ? $normalized['phdHolders'] : [], 0, 10)
            ));
            $normalized['dean'] = [
                'name' => (string) ($normalized['dean']['name'] ?? ''),
                'designation' => (string) ($normalized['dean']['designation'] ?? ''),
                'researchInterest' => (string) ($normalized['dean']['researchInterest'] ?? ''),
            ];
            $normalized['quickLinks'] = $quickLinks;
        }

        if ($section === 'funded-research') {
            $normalized['funding'] = array_values(array_map(
                static fn (array $row): array => [
                    'year' => (string) ($row['year'] ?? ''),
                    'amount' => (string) ($row['amount'] ?? ''),
                ],
                array_slice(is_array($normalized['funding'] ?? null) ? $normalized['funding'] : [], 0, 10)
            ));
            $normalized['fundingReport'] = [
                'label' => (string) ($normalized['fundingReport']['label'] ?? $normalized['fundingReport']['title'] ?? 'Funded Research Report'),
                'url' => (string) ($normalized['fundingReport']['url'] ?? ''),
                'fileUrl' => isset($normalized['fundingReport']['fileUrl']) ? (string) $normalized['fundingReport']['fileUrl'] : null,
                'fileName' => isset($normalized['fundingReport']['fileName']) ? (string) $normalized['fundingReport']['fileName'] : null,
            ];
        }

        if ($section === 'publications') {
            $normalized['books'] = array_values(array_map(
                static fn (array $row): array => [
                    'year' => (string) ($row['year'] ?? ''),
                    'count' => (string) ($row['count'] ?? ''),
                ],
                array_slice(is_array($normalized['books'] ?? null) ? $normalized['books'] : [], 0, 8)
            ));
            $normalized['journals'] = array_values(array_map(
                static fn (array $row): array => [
                    'year' => (string) ($row['year'] ?? ''),
                    'journalCount' => (string) ($row['journalCount'] ?? ''),
                    'conferenceCount' => (string) ($row['conferenceCount'] ?? ''),
                ],
                array_slice(is_array($normalized['journals'] ?? null) ? $normalized['journals'] : [], 0, 6)
            ));
            $pdfs = $normalizeLinks(is_array($normalized['publicationPdfs'] ?? null) ? $normalized['publicationPdfs'] : [], 3);
            while (count($pdfs) < 3) {
                $pdfs[] = ['label' => '', 'url' => '', 'fileUrl' => null, 'fileName' => null];
            }
            $normalized['publicationPdfs'] = $pdfs;
        }

        if ($section === 'patents') {
            $normalized['patents'] = array_values(array_map(
                static fn (array $row): array => [
                    'sno' => (string) ($row['sno'] ?? ''),
                    'department' => (string) ($row['department'] ?? ''),
                    'names' => (string) ($row['names'] ?? ''),
                    'title' => (string) ($row['title'] ?? ''),
                    'office' => (string) ($row['office'] ?? ''),
                    'year' => (string) ($row['year'] ?? ''),
                    'appNo' => (string) ($row['appNo'] ?? ''),
                    'status' => (string) ($row['status'] ?? ''),
                ],
                array_slice(is_array($normalized['patents'] ?? null) ? $normalized['patents'] : [], 0, 20)
            ));
            $normalized['patentYears'] = array_values(array_slice(
                array_unique(array_map(static fn (mixed $year): string => (string) $year, is_array($normalized['patentYears'] ?? null) ? $normalized['patentYears'] : [])),
                0,
                6
            ));
        }

        if ($section === 'consultancy') {
            $normalized['consultancyRevenue'] = array_values(array_map(
                static fn (array $row): array => [
                    'year' => (string) ($row['year'] ?? ''),
                    'value' => (string) ($row['value'] ?? ''),
                    'note' => (string) ($row['note'] ?? ''),
                ],
                array_slice(is_array($normalized['consultancyRevenue'] ?? null) ? $normalized['consultancyRevenue'] : [], 0, 10)
            ));
            $normalized['consultancyReport'] = [
                'label' => (string) ($normalized['consultancyReport']['label'] ?? $normalized['consultancyReport']['title'] ?? 'Consultancy Report'),
                'url' => (string) ($normalized['consultancyReport']['url'] ?? ''),
                'fileUrl' => isset($normalized['consultancyReport']['fileUrl']) ? (string) $normalized['consultancyReport']['fileUrl'] : null,
                'fileName' => isset($normalized['consultancyReport']['fileName']) ? (string) $normalized['consultancyReport']['fileName'] : null,
            ];
            $normalized['industryPartners'] = array_values(array_map(
                static fn (array $row): array => [
                    'name' => (string) ($row['name'] ?? ''),
                    'tagline' => (string) ($row['tagline'] ?? ''),
                    'description' => (string) ($row['description'] ?? ''),
                    'tags' => array_values(array_slice(array_map(static fn (mixed $tag): string => (string) $tag, is_array($row['tags'] ?? null) ? $row['tags'] : []), 0, 3)),
                    'imageUrl' => isset($row['imageUrl']) ? (string) $row['imageUrl'] : null,
                ],
                array_slice(is_array($normalized['industryPartners'] ?? null) ? $normalized['industryPartners'] : [], 0, 9)
            ));
        }

        if ($section === 'research-facility') {
            $normalized['facilities'] = array_values(array_map(
                static fn (array $row): array => [
                    'title' => (string) ($row['title'] ?? 'Facility'),
                    'description' => (string) ($row['description'] ?? ''),
                    'imageUrl' => isset($row['imageUrl']) ? (string) $row['imageUrl'] : null,
                ],
                array_slice(is_array($normalized['facilities'] ?? null) ? $normalized['facilities'] : [], 0, 6)
            ));
        }

        if ($section === 'iic') {
            $normalized['iicAchievementsDetailed'] = array_values(array_map(
                static fn (array $row): array => [
                    'title' => (string) ($row['title'] ?? ''),
                    'imageUrl' => isset($row['imageUrl']) ? (string) $row['imageUrl'] : null,
                ],
                array_slice(is_array($normalized['iicAchievementsDetailed'] ?? null) ? $normalized['iicAchievementsDetailed'] : [], 0, 4)
            ));
            $normalized['iicGalleryDetailed'] = array_values(array_map(
                static fn (array $row): array => [
                    'label' => (string) ($row['label'] ?? ''),
                    'imageUrl' => isset($row['imageUrl']) ? (string) $row['imageUrl'] : null,
                ],
                array_slice(is_array($normalized['iicGalleryDetailed'] ?? null) ? $normalized['iicGalleryDetailed'] : [], 0, 12)
            ));
            $groups = is_array($normalized['iicCommitteeGroups'] ?? null) ? $normalized['iicCommitteeGroups'] : [];
            $normalizeCommitteeRows = static fn (mixed $rows, int $max): array => array_values(array_map(
                static fn (array $row): array => [
                    'left' => (string) ($row['left'] ?? ''),
                    'right' => (string) ($row['right'] ?? ''),
                ],
                array_slice(is_array($rows) ? $rows : [], 0, $max)
            ));
            $normalized['iicCommitteeGroups'] = [
                'staff' => $normalizeCommitteeRows($groups['staff'] ?? [], 12),
                'expert' => $normalizeCommitteeRows($groups['expert'] ?? [], 8),
                'support' => $normalizeCommitteeRows($groups['support'] ?? [], 6),
                'student' => $normalizeCommitteeRows($groups['student'] ?? [], 12),
            ];
            $normalized['iicReportsDetailed'] = $normalizeLinks(is_array($normalized['iicReportsDetailed'] ?? null) ? $normalized['iicReportsDetailed'] : [], 4);
        }

        if ($section === 'nirf') {
            $normalized['nirfCards'] = array_values(array_map(
                static fn (array $row): array => [
                    'title' => (string) ($row['title'] ?? ''),
                    'year' => (string) ($row['year'] ?? ''),
                    'note' => (string) ($row['note'] ?? ''),
                    'url' => (string) ($row['url'] ?? ''),
                    'fileUrl' => isset($row['fileUrl']) ? (string) $row['fileUrl'] : null,
                    'fileName' => isset($row['fileName']) ? (string) $row['fileName'] : null,
                ],
                array_slice(is_array($normalized['nirfCards'] ?? null) ? $normalized['nirfCards'] : [], 0, 6)
            ));
        }

        if ($section === 'downloads') {
            $normalized['topButtons'] = $normalizeLinks(is_array($normalized['topButtons'] ?? null) ? $normalized['topButtons'] : [], 4);
            $normalized['leftLinks'] = $normalizeLinks(is_array($normalized['leftLinks'] ?? null) ? $normalized['leftLinks'] : [], 6);
            $normalized['rightLinks'] = $normalizeLinks(is_array($normalized['rightLinks'] ?? null) ? $normalized['rightLinks'] : [], 6);
        }

        if (in_array($section, ['research-conventions', 'research-policy'], true)) {
            $normalized['documents'] = array_values(array_map(
                static fn (array $row): array => [
                    'title' => (string) ($row['title'] ?? $row['label'] ?? ''),
                    'label' => (string) ($row['label'] ?? $row['title'] ?? ''),
                    'url' => (string) ($row['url'] ?? ''),
                    'fileUrl' => isset($row['fileUrl']) ? (string) $row['fileUrl'] : null,
                    'fileName' => isset($row['fileName']) ? (string) $row['fileName'] : null,
                ],
                array_slice(is_array($normalized['documents'] ?? null) ? $normalized['documents'] : [], 0, 12)
            ));
        }

        return $this->normalizeNestedDisplayOrder($normalized);
    }

    private function validateFacilitiesPayload(Request $request, string $section): void
    {
        $rules = match ($section) {
            'central-computing' => [
                'stats' => ['required', 'array', 'max:5'],
                'stats.*.label' => ['required', 'string', 'max:15'],
                'stats.*.value' => ['required', 'string', 'max:6'],
                'staff' => ['required', 'array', 'max:8'],
                'staff.*.name' => ['required', 'string', 'max:30'],
                'staff.*.role' => ['required', 'string', 'max:40'],
                'staff.*.desc' => ['nullable', 'string', 'max:180'],
                'labs' => ['required', 'array', 'max:6'],
                'labs.*.name' => ['required', 'string', 'max:30'],
                'labs.*.pcCount' => ['required', 'string', 'max:5'],
                'labs.*.specs' => ['required', 'string', 'max:120'],
                'labs.*.specLine' => ['nullable', 'string', 'max:120'],
                'labs.*.image' => ['nullable'],
                'labs.*.imageUrl' => ['nullable', 'string', 'max:280'],
            ],
            'counselling-cell' => [
                'general' => ['required', 'array'],
                'general.title' => ['required', 'string', 'max:50'],
                'general.description' => ['required', 'string', 'max:400'],
                'staff' => ['required', 'array', 'max:6'],
                'staff.*.name' => ['required', 'string', 'max:30'],
                'staff.*.role' => ['required', 'string', 'max:40'],
                'staff.*.desc' => ['nullable', 'string', 'max:150'],
                'staff.*.imageUrl' => ['nullable', 'string', 'max:280'],
                'mentors' => ['required', 'array', 'max:8'],
                'mentors.*.title' => ['required', 'string', 'max:40'],
                'mentors.*.description' => ['required', 'string', 'max:150'],
            ],
            'differently-abled', 'health-facilities' => [
                'items' => ['required', 'array', 'max:18'],
                'items.*.name' => ['required', 'string', 'max:40'],
                'items.*.description' => ['required', 'string', 'max:150'],
                'items.*.icon' => ['nullable', 'string', 'max:24'],
                'items.*.imageUrl' => ['nullable', 'string', 'max:280'],
            ],
            'ladies-common-room' => [
                'general' => ['required', 'array'],
                'general.title' => ['required', 'string', 'max:30'],
                'general.description' => ['required', 'string', 'max:280'],
                'general.imageUrl' => ['nullable', 'string', 'max:280'],
                'activities' => ['nullable', 'array', 'max:6'],
                'activities.*.name' => ['nullable', 'string', 'max:30'],
                'activities.*.description' => ['nullable', 'string', 'max:120'],
                'activities.*.imageUrl' => ['nullable', 'string', 'max:280'],
                'additionalAmenities' => ['nullable', 'array', 'max:6'],
                'additionalAmenities.*.name' => ['required', 'string', 'max:40'],
                'additionalAmenities.*.description' => ['required', 'string', 'max:150'],
                'additionalAmenities.*.imageUrl' => ['nullable', 'string', 'max:280'],
            ],
            'library' => [
                'librarySections' => ['required', 'array', 'max:5'],
                'librarySections.*.heading' => ['required', 'string', 'max:80'],
                'librarySections.*.paragraph' => ['required', 'string', 'max:1000'],
                'stats' => ['required', 'array', 'max:8'],
                'stats.*.label' => ['required', 'string', 'max:30'],
                'stats.*.value' => ['required', 'string', 'max:10'],
                'stats.*.vendor' => ['nullable', 'string', 'max:40'],
                'eResources' => ['nullable', 'array', 'max:10'],
                'eResources.*.title' => ['required', 'string', 'max:60'],
                'eResources.*.desc' => ['nullable', 'string', 'max:200'],
                'eResources.*.value' => ['nullable', 'string', 'max:30'],
                'delnetFacilities' => ['nullable', 'array', 'max:15'],
                'delnetFacilities.*.label' => ['required', 'string', 'max:120'],
                'delnetFacilities.*.value' => ['nullable', 'string', 'max:20'],
                'facilitiesList' => ['nullable', 'array', 'max:15'],
                'facilitiesList.*' => ['required', 'string', 'max:120'],
                'memberships' => ['nullable', 'array', 'max:10'],
                'memberships.*.title' => ['nullable', 'string', 'max:120'],
                'memberships.*.desc' => ['nullable', 'string', 'max:200'],
                'memberships.*.loc' => ['nullable', 'string', 'max:80'],
                'staffRules' => ['nullable', 'array', 'max:20'],
                'staffRules.*' => ['required', 'string', 'max:180'],
                'studentRules' => ['nullable', 'array', 'max:20'],
                'studentRules.*' => ['required', 'string', 'max:180'],
                'fines' => ['nullable', 'array', 'max:10'],
                'fines.*.period' => ['required', 'string', 'max:40'],
                'fines.*.amount' => ['required', 'string', 'max:80'],
                'rules' => ['nullable', 'array', 'max:25'],
                'rules.*' => ['required', 'string', 'max:120'],
                'tabs' => ['nullable', 'array', 'max:10'],
                'tabs.*.label' => ['required', 'string', 'max:25'],
                'tabs.*.content' => ['nullable', 'string', 'max:300'],
                'convenor' => ['nullable', 'array'],
                'convenor.name' => ['required_with:convenor', 'string', 'max:50'],
                'convenor.role' => ['nullable', 'string', 'max:60'],
                'convenor.sub' => ['nullable', 'string', 'max:80'],
                'convener' => ['nullable', 'array'],
                'convener.name' => ['required_with:convener', 'string', 'max:50'],
                'convener.role' => ['nullable', 'string', 'max:60'],
                'convener.sub' => ['nullable', 'string', 'max:80'],
                'committee' => ['nullable', 'array', 'max:15'],
                'committee.*.name' => ['required', 'string', 'max:50'],
                'committee.*.role' => ['required', 'string', 'max:60'],
                'committee.*.sub' => ['nullable', 'string', 'max:80'],
                'gallery' => ['nullable', 'array', 'max:20'],
                'gallery.*.label' => ['nullable', 'string', 'max:120'],
                'gallery.*.imageUrl' => ['nullable', 'string', 'max:280'],
                'contact' => ['required', 'array'],
                'contact.phone' => ['nullable', 'string', 'max:20'],
                'contact.email' => ['nullable', 'string', 'max:60'],
                'contact.address' => ['nullable', 'string', 'max:250'],
            ],
            'sports-gymkhana' => [
                'sports' => ['required', 'array', 'max:15'],
                'sports.*.name' => ['required', 'string', 'max:25'],
                'sports.*.icon' => ['nullable', 'string', 'max:6'],
                'achievements' => ['required', 'array', 'max:10'],
                'achievements.*' => ['required', 'string', 'max:120'],
                'results' => ['required', 'array', 'max:5'],
                'results.*.year' => ['required', 'string', 'max:10'],
                'results.*.entry' => ['nullable', 'string', 'max:80'],
                'results.*.cricket' => ['nullable', 'string', 'max:40'],
                'results.*.football' => ['nullable', 'string', 'max:40'],
                'results.*.kabaddi' => ['nullable', 'string', 'max:40'],
                'rules' => ['required', 'array', 'max:10'],
                'rules.*' => ['required', 'string', 'max:200'],
                'gallery' => ['nullable', 'array', 'max:8'],
                'gallery.*.label' => ['nullable', 'string', 'max:120'],
                'gallery.*.imageUrl' => ['nullable', 'string', 'max:280'],
            ],
            default => [
                'slug' => [
                    Rule::in(array_keys(self::FACILITIES_SECTION_FOLDERS)),
                ],
            ],
        };

        $input = $request->all();
        $normalizeUploadedFiles = static function (mixed $value) use (&$normalizeUploadedFiles): mixed {
            if ($value instanceof UploadedFile) {
                return '__uploaded_file__';
            }
            if (is_array($value)) {
                $normalized = [];
                foreach ($value as $key => $item) {
                    $normalized[$key] = $normalizeUploadedFiles($item);
                }

                return $normalized;
            }

            return $value;
        };

        Validator::make($normalizeUploadedFiles($input), $rules)->validate();
    }

    private function normalizeFacilitiesPayload(string $section, array $data): array
    {
        $normalized = $data;
        $normalized['slug'] = $section;
        $normalized['updatedAt'] = now()->toIso8601String();

        if ($section === 'central-computing') {
            $normalized['stats'] = array_values(array_map(
                static fn (array $row): array => [
                    'label' => (string) ($row['label'] ?? ''),
                    'value' => (string) ($row['value'] ?? ''),
                ],
                array_slice(is_array($normalized['stats'] ?? null) ? $normalized['stats'] : [], 0, 5)
            ));
            $normalized['staff'] = array_values(array_map(
                static fn (array $row): array => [
                    'name' => (string) ($row['name'] ?? ''),
                    'role' => (string) ($row['role'] ?? ''),
                    'desc' => isset($row['desc']) ? (string) $row['desc'] : '',
                ],
                array_slice(is_array($normalized['staff'] ?? null) ? $normalized['staff'] : [], 0, 8)
            ));
            $normalized['labs'] = array_values(array_map(
                static fn (array $row): array => [
                    'name' => (string) ($row['name'] ?? ''),
                    'pcCount' => (string) ($row['pcCount'] ?? ''),
                    'specs' => (string) ($row['specs'] ?? ''),
                    'specLine' => (string) ($row['specLine'] ?? ''),
                    'image' => isset($row['image']) ? (string) $row['image'] : (isset($row['imageUrl']) ? (string) $row['imageUrl'] : null),
                    'imageUrl' => isset($row['imageUrl']) ? (string) $row['imageUrl'] : (isset($row['image']) ? (string) $row['image'] : null),
                ],
                array_slice(is_array($normalized['labs'] ?? null) ? $normalized['labs'] : [], 0, 6)
            ));
        }

        if ($section === 'counselling-cell') {
            $general = is_array($normalized['general'] ?? null) ? $normalized['general'] : [];
            $normalized['general'] = [
                'title' => (string) ($general['title'] ?? ''),
                'description' => (string) ($general['description'] ?? ''),
            ];
            $normalized['staff'] = array_values(array_map(
                static fn (array $row): array => [
                    'name' => (string) ($row['name'] ?? ''),
                    'role' => (string) ($row['role'] ?? ''),
                    'desc' => (string) ($row['desc'] ?? ''),
                    'imageUrl' => isset($row['imageUrl']) ? (string) $row['imageUrl'] : null,
                ],
                array_slice(is_array($normalized['staff'] ?? null) ? $normalized['staff'] : [], 0, 6)
            ));
            $normalized['mentors'] = array_values(array_map(
                static fn (array $row): array => [
                    'title' => (string) ($row['title'] ?? ''),
                    'description' => (string) ($row['description'] ?? ''),
                ],
                array_slice(is_array($normalized['mentors'] ?? null) ? $normalized['mentors'] : [], 0, 8)
            ));
        }

        if (in_array($section, ['differently-abled', 'health-facilities'], true)) {
            $normalized['items'] = array_values(array_map(
                static fn (array $row): array => [
                    'name' => (string) ($row['name'] ?? ''),
                    'description' => (string) ($row['description'] ?? ''),
                    'icon' => isset($row['icon']) ? (string) $row['icon'] : null,
                    'imageUrl' => isset($row['imageUrl']) ? (string) $row['imageUrl'] : null,
                ],
                array_slice(is_array($normalized['items'] ?? null) ? $normalized['items'] : [], 0, 18)
            ));
        }

        if ($section === 'ladies-common-room') {
            $general = is_array($normalized['general'] ?? null) ? $normalized['general'] : [];
            $normalized['general'] = [
                'title' => (string) ($general['title'] ?? ''),
                'description' => (string) ($general['description'] ?? ''),
                'imageUrl' => isset($general['imageUrl']) ? (string) $general['imageUrl'] : null,
            ];
            $existingActivities = [];
            $existingRecord = PageData::query()->where('slug', "facilities/{$section}")->first();
            if (is_array($existingRecord?->data)) {
                $existingActivities = is_array($existingRecord->data['activities'] ?? null)
                    ? $existingRecord->data['activities']
                    : [];
            }
            $incomingActivities = array_values(array_map(
                static fn (array $row): array => [
                    'name' => (string) ($row['name'] ?? ''),
                    'description' => (string) ($row['description'] ?? ''),
                    'imageUrl' => isset($row['imageUrl']) ? (string) $row['imageUrl'] : null,
                ],
                array_slice(is_array($normalized['activities'] ?? null) ? $normalized['activities'] : [], 0, 6)
            ));
            $normalized['activities'] = count($existingActivities) > 0 ? $existingActivities : $incomingActivities;
            $normalized['additionalAmenities'] = array_values(array_map(
                static fn (array $row): array => [
                    'name' => (string) ($row['name'] ?? ''),
                    'description' => (string) ($row['description'] ?? ''),
                    'imageUrl' => isset($row['imageUrl']) ? (string) $row['imageUrl'] : null,
                ],
                array_slice(is_array($normalized['additionalAmenities'] ?? null) ? $normalized['additionalAmenities'] : [], 0, 6)
            ));
        }

        if ($section === 'library') {
            $normalized['librarySections'] = array_values(array_map(
                static fn (array $row): array => [
                    'heading' => (string) ($row['heading'] ?? ''),
                    'paragraph' => (string) ($row['paragraph'] ?? ''),
                ],
                array_slice(is_array($normalized['librarySections'] ?? null) ? $normalized['librarySections'] : [], 0, 5)
            ));
            $normalized['stats'] = array_values(array_map(
                static fn (array $row): array => [
                    'label' => (string) ($row['label'] ?? ''),
                    'value' => (string) ($row['value'] ?? ''),
                    'vendor' => isset($row['vendor']) ? (string) $row['vendor'] : '',
                ],
                array_slice(is_array($normalized['stats'] ?? null) ? $normalized['stats'] : [], 0, 8)
            ));
            $normalized['eResources'] = array_values(array_map(
                static fn (array $row): array => [
                    'title' => (string) ($row['title'] ?? ''),
                    'desc' => isset($row['desc']) ? (string) $row['desc'] : '',
                    'value' => isset($row['value']) ? (string) $row['value'] : '',
                ],
                array_slice(is_array($normalized['eResources'] ?? null) ? $normalized['eResources'] : [], 0, 10)
            ));
            $normalized['delnetFacilities'] = array_values(array_map(
                static fn (array $row): array => [
                    'label' => (string) ($row['label'] ?? ''),
                    'value' => isset($row['value']) ? (string) $row['value'] : '',
                ],
                array_slice(is_array($normalized['delnetFacilities'] ?? null) ? $normalized['delnetFacilities'] : [], 0, 15)
            ));
            $normalized['facilitiesList'] = array_values(array_slice(
                array_map(static fn (mixed $item): string => trim((string) $item), is_array($normalized['facilitiesList'] ?? null) ? $normalized['facilitiesList'] : []),
                0,
                15
            ));
            $normalized['memberships'] = array_values(array_map(
                static fn (mixed $item): array => [
                    'title' => is_array($item) ? (string) ($item['title'] ?? '') : trim((string) $item),
                    'desc' => is_array($item) ? (string) ($item['desc'] ?? '') : '',
                    'loc' => is_array($item) ? (string) ($item['loc'] ?? '') : '',
                ],
                array_slice(is_array($normalized['memberships'] ?? null) ? $normalized['memberships'] : [], 0, 10)
            ));
            $normalized['staffRules'] = array_values(array_slice(
                array_map(static fn (mixed $item): string => trim((string) $item), is_array($normalized['staffRules'] ?? null) ? $normalized['staffRules'] : []),
                0,
                20
            ));
            $normalized['studentRules'] = array_values(array_slice(
                array_map(static fn (mixed $item): string => trim((string) $item), is_array($normalized['studentRules'] ?? null) ? $normalized['studentRules'] : []),
                0,
                20
            ));
            $normalized['fines'] = array_values(array_map(
                static fn (array $row): array => [
                    'period' => (string) ($row['period'] ?? ''),
                    'amount' => (string) ($row['amount'] ?? ''),
                ],
                array_slice(is_array($normalized['fines'] ?? null) ? $normalized['fines'] : [], 0, 10)
            ));
            $normalized['rules'] = array_values(array_slice(
                array_map(static fn (mixed $item): string => trim((string) $item), is_array($normalized['rules'] ?? null) ? $normalized['rules'] : []),
                0,
                25
            ));
            $normalized['tabs'] = array_values(array_map(
                static fn (array $row): array => [
                    'label' => (string) ($row['label'] ?? ''),
                    'content' => isset($row['content']) ? (string) $row['content'] : null,
                ],
                array_slice(is_array($normalized['tabs'] ?? null) ? $normalized['tabs'] : [], 0, 10)
            ));
            $normalized['committee'] = array_values(array_map(
                static fn (array $row): array => [
                    'name' => (string) ($row['name'] ?? ''),
                    'role' => (string) ($row['role'] ?? ''),
                    'sub' => isset($row['sub']) ? (string) $row['sub'] : null,
                ],
                array_slice(is_array($normalized['committee'] ?? null) ? $normalized['committee'] : [], 0, 15)
            ));
            $convenor = is_array($normalized['convenor'] ?? null)
                ? $normalized['convenor']
                : (is_array($normalized['convener'] ?? null) ? $normalized['convener'] : null);
            if (! is_array($convenor)) {
                $convenorFromCommittee = collect($normalized['committee'])
                    ->first(static fn (array $row): bool => in_array(strtolower((string) ($row['role'] ?? '')), ['convener', 'convenor'], true));
                $convenor = is_array($convenorFromCommittee) ? $convenorFromCommittee : [];
            }
            $normalized['convenor'] = [
                'name' => (string) ($convenor['name'] ?? ''),
                'role' => (string) ($convenor['role'] ?? 'Convenor'),
                'sub' => isset($convenor['sub']) ? (string) $convenor['sub'] : '',
            ];
            $normalized['convener'] = $normalized['convenor'];
            $normalized['gallery'] = array_values(array_map(
                static fn (array $row): array => [
                    'label' => isset($row['label']) ? (string) $row['label'] : null,
                    'imageUrl' => isset($row['imageUrl']) ? (string) $row['imageUrl'] : null,
                ],
                array_slice(is_array($normalized['gallery'] ?? null) ? $normalized['gallery'] : [], 0, 20)
            ));
            if ($normalized['facilitiesList'] === [] && $normalized['delnetFacilities'] !== []) {
                $normalized['facilitiesList'] = array_values(array_slice(
                    array_map(static fn (array $row): string => trim((string) ($row['label'] ?? '')), $normalized['delnetFacilities']),
                    0,
                    15
                ));
            }
            $contact = is_array($normalized['contact'] ?? null) ? $normalized['contact'] : [];
            $normalized['contact'] = [
                'phone' => (string) ($contact['phone'] ?? ''),
                'email' => (string) ($contact['email'] ?? ''),
                'address' => (string) ($contact['address'] ?? ''),
            ];
        }

        if ($section === 'sports-gymkhana') {
            $normalized['sports'] = array_values(array_map(
                static fn (array $row): array => [
                    'name' => (string) ($row['name'] ?? ''),
                    'icon' => (string) ($row['icon'] ?? ''),
                ],
                array_slice(is_array($normalized['sports'] ?? null) ? $normalized['sports'] : [], 0, 15)
            ));
            $normalized['achievements'] = array_values(array_slice(
                array_map(static fn (mixed $item): string => trim((string) $item), is_array($normalized['achievements'] ?? null) ? $normalized['achievements'] : []),
                0,
                10
            ));
            $normalized['results'] = array_values(array_map(
                static function (array $row): array {
                    $year = (string) ($row['year'] ?? '');
                    $entry = trim((string) ($row['entry'] ?? ''));
                    $cricket = trim((string) ($row['cricket'] ?? ''));
                    $football = trim((string) ($row['football'] ?? ''));
                    $kabaddi = trim((string) ($row['kabaddi'] ?? ''));

                    if ($entry !== '' && ($cricket === '' && $football === '' && $kabaddi === '')) {
                        foreach (explode('|', $entry) as $chunk) {
                            [$lhs, $rhs] = array_pad(explode(':', $chunk, 2), 2, '');
                            $label = strtolower(trim($lhs));
                            $value = trim($rhs);
                            if ($value === '') {
                                continue;
                            }
                            if (str_contains($label, 'cricket')) {
                                $cricket = $value;
                            } elseif (str_contains($label, 'football')) {
                                $football = $value;
                            } elseif (str_contains($label, 'kabaddi')) {
                                $kabaddi = $value;
                            }
                        }
                    }

                    return [
                        'year' => $year,
                        'cricket' => $cricket,
                        'football' => $football,
                        'kabaddi' => $kabaddi,
                        'entry' => $entry,
                    ];
                },
                array_slice(is_array($normalized['results'] ?? null) ? $normalized['results'] : [], 0, 5)
            ));
            $normalized['rules'] = array_values(array_slice(
                array_map(static fn (mixed $item): string => trim((string) $item), is_array($normalized['rules'] ?? null) ? $normalized['rules'] : []),
                0,
                10
            ));
            $normalized['gallery'] = array_values(array_map(
                static fn (array $row): array => [
                    'label' => isset($row['label']) ? (string) $row['label'] : null,
                    'imageUrl' => isset($row['imageUrl']) ? (string) $row['imageUrl'] : null,
                ],
                array_slice(is_array($normalized['gallery'] ?? null) ? $normalized['gallery'] : [], 0, 8)
            ));
        }

        return $this->normalizeNestedDisplayOrder($normalized);
    }

    private function validateStudentCareerPayload(Request $request, string $section): void
    {
        $allowed = array_keys(self::STUDENT_CAREER_SECTION_FOLDERS);
        if (! in_array($section, $allowed, true)) {
            Validator::make(['slug' => $section], ['slug' => [Rule::in($allowed)]])->validate();

            return;
        }

        // Keep student-career schemas flexible for existing seeded/manual content while still validating shape.
        Validator::make($request->all(), [
            'updatedAt' => ['nullable', 'string', 'max:100'],
        ])->validate();
    }

    private function normalizeStudentCareerPayload(string $section, array $data): array
    {
        $normalized = $data;
        $normalized['slug'] = $section;
        $normalized['updatedAt'] = now()->toIso8601String();

        return $this->normalizeNestedDisplayOrder($normalized);
    }

    private function validateCommitteesPayload(Request $request, string $section): void
    {
        $allowed = array_keys(self::COMMITTEES_SECTION_FOLDERS);
        if (! in_array($section, $allowed, true)) {
            Validator::make(['slug' => $section], ['slug' => [Rule::in($allowed)]])->validate();

            return;
        }

        $request->validate(match ($section) {
            'cdc' => [
                'responsibilities' => ['nullable', 'array', 'max:10'],
                'responsibilities.*' => ['required', 'string', 'min:80', 'max:120'],
                'members' => ['nullable', 'array', 'max:20'],
                'members.*.post' => ['required', 'string', 'max:60'],
                'members.*.name' => ['required', 'string', 'max:80'],
            ],
            'iqac' => [
                'objectives' => ['nullable', 'array', 'max:10'],
                'objectives.*' => ['required', 'string', 'min:80', 'max:120'],
                'members' => ['nullable', 'array', 'max:20'],
                'members.*.name' => ['required', 'string', 'max:80'],
                'members.*.designation' => ['required', 'string', 'max:80'],
                'reports.*.year' => ['required', 'string', 'max:20'],
                'reports.*.fileUrl' => ['nullable', 'string', 'max:300'],
                'reports.*.fileName' => ['nullable', 'string', 'max:150'],
                'reports' => ['nullable', 'array', 'max:12'],
                'momReports' => ['nullable', 'array', 'max:12'],
                'momReports.*.year' => ['required', 'string', 'max:20'],
                'momReports.*.fileUrl' => ['nullable', 'string', 'max:300'],
                'momReports.*.fileName' => ['nullable', 'string', 'max:150'],
            ],
            'anti-ragging' => [
                'objectives' => ['nullable', 'array', 'max:10'],
                'objectives.*' => ['required', 'string', 'min:80', 'max:120'],
                'members' => ['nullable', 'array', 'max:15'],
                'members.*.name' => ['required', 'string', 'max:80'],
                'members.*.designation' => ['required', 'string', 'max:80'],
                'members.*.contact' => ['nullable', 'string', 'max:40'],
            ],
            'grievance' => [
                'objectives' => ['nullable', 'array', 'max:10'],
                'objectives.*' => ['required', 'string', 'min:80', 'max:120'],
                'members' => ['nullable', 'array', 'max:15'],
                'members.*.post' => ['required', 'string', 'max:80'],
                'members.*.name' => ['required', 'string', 'max:80'],
                'members.*.email' => ['nullable', 'string', 'max:40'],
            ],
            'sgrc' => [
                'guidelines' => ['nullable', 'array', 'max:12'],
                'guidelines.*' => ['required', 'string', 'max:220'],
                'members' => ['nullable', 'array', 'max:15'],
                'members.*.post' => ['required', 'string', 'max:80'],
                'members.*.name' => ['required', 'string', 'max:80'],
            ],
            'sc-st' => [
                'objectives' => ['nullable', 'array', 'max:10'],
                'objectives.*' => ['required', 'string', 'min:80', 'max:100'],
                'members' => ['nullable', 'array', 'max:15'],
                'members.*.name' => ['required', 'string', 'max:80'],
                'members.*.designation' => ['required', 'string', 'max:80'],
            ],
            'icc' => [
                'objectives' => ['nullable', 'array', 'max:10'],
                'objectives.*' => ['required', 'string', 'min:80', 'max:120'],
                'members' => ['nullable', 'array', 'max:15'],
                'members.*.post' => ['required', 'string', 'max:80'],
                'members.*.name' => ['required', 'string', 'max:80'],
                'members.*.email' => ['nullable', 'string', 'max:40'],
                'members.*.contact' => ['nullable', 'string', 'max:40'],
                'members.*.address' => ['nullable', 'string', 'max:180'],
            ],
            'equal-opportunity' => [
                'objectives' => ['nullable', 'array', 'max:10'],
                'objectives.*' => ['string', 'min:50', 'max:150'],
                'activities' => ['nullable', 'array', 'max:15'],
                'activities.*' => ['string', 'min:30', 'max:200'],
                'documents' => ['nullable', 'array', 'max:10'],
                'documents.*.title' => ['nullable', 'string', 'max:120'],
                'documents.*.fileUrl' => ['nullable', 'string', 'max:300'],
                'documents.*.pdfUrl' => ['nullable', 'string', 'max:300'],
                'documents.*.imageUrl' => ['nullable', 'string', 'max:300'],
            ],
            'sedg' => [
                'aboutPoints' => ['nullable', 'array', 'max:10'],
                'aboutPoints.*' => ['string', 'min:50', 'max:150'],
                'initiatives' => ['nullable', 'array', 'max:15'],
                'initiatives.*' => ['string', 'min:30', 'max:200'],
                'documents' => ['nullable', 'array', 'max:10'],
                'documents.*.title' => ['nullable', 'string', 'max:120'],
                'documents.*.fileUrl' => ['nullable', 'string', 'max:300'],
                'documents.*.pdfUrl' => ['nullable', 'string', 'max:300'],
                'documents.*.imageUrl' => ['nullable', 'string', 'max:300'],
            ],
            default => [
                'slug' => [Rule::in($allowed)],
            ],
        });
    }

    private function normalizeCommitteesPayload(string $section, array $data): array
    {
        $normalized = $data;
        $normalized['slug'] = $section;
        $normalized['updatedAt'] = now()->toIso8601String();

        if (isset($normalized['responsibilities']) && is_array($normalized['responsibilities'])) {
            $normalized['responsibilities'] = array_values(array_slice(array_filter(
                array_map(static fn (mixed $item): string => trim((string) $item), $normalized['responsibilities']),
                static fn (string $item): bool => $item !== ''
            ), 0, 10));
        }

        if (isset($normalized['objectives']) && is_array($normalized['objectives'])) {
            $maxLength = match ($section) {
                'sc-st' => 100,
                'equal-opportunity' => 150,
                default => 120,
            };
            $normalized['objectives'] = array_values(array_slice(array_filter(
                array_map(static fn (mixed $item): string => Str::limit(trim((string) $item), $maxLength, ''), $normalized['objectives']),
                static fn (string $item): bool => $item !== ''
            ), 0, 10));
        }

        if (isset($normalized['activities']) && is_array($normalized['activities'])) {
            $normalized['activities'] = array_values(array_slice(array_filter(
                array_map(static fn (mixed $item): string => Str::limit(trim((string) $item), 200, ''), $normalized['activities']),
                static fn (string $item): bool => $item !== ''
            ), 0, 15));
        }

        if (isset($normalized['aboutPoints']) && is_array($normalized['aboutPoints'])) {
            $normalized['aboutPoints'] = array_values(array_slice(array_filter(
                array_map(static fn (mixed $item): string => Str::limit(trim((string) $item), 150, ''), $normalized['aboutPoints']),
                static fn (string $item): bool => $item !== ''
            ), 0, 10));
        }

        if (isset($normalized['initiatives']) && is_array($normalized['initiatives'])) {
            $normalized['initiatives'] = array_values(array_slice(array_filter(
                array_map(static fn (mixed $item): string => Str::limit(trim((string) $item), 200, ''), $normalized['initiatives']),
                static fn (string $item): bool => $item !== ''
            ), 0, 15));
        }

        if (isset($normalized['guidelines']) && is_array($normalized['guidelines'])) {
            $normalized['guidelines'] = array_values(array_slice(array_filter(
                array_map(static fn (mixed $item): string => Str::limit(trim((string) $item), 220, ''), $normalized['guidelines']),
                static fn (string $item): bool => $item !== ''
            ), 0, 12));
        }

        if (isset($normalized['members']) && is_array($normalized['members'])) {
            $maxMembers = $section === 'cdc' ? 20 : 15;
            $normalized['members'] = array_values(array_slice(array_map(
                static function (array $row): array {
                    return [
                        'post' => trim((string) ($row['post'] ?? '')),
                        'name' => trim((string) ($row['name'] ?? '')),
                        'designation' => trim((string) ($row['designation'] ?? '')),
                        'contact' => trim((string) ($row['contact'] ?? '')),
                        'email' => trim((string) ($row['email'] ?? '')),
                        'address' => trim((string) ($row['address'] ?? '')),
                    ];
                },
                $normalized['members']
            ), 0, $maxMembers));
        }

        if (isset($normalized['reports']) && is_array($normalized['reports'])) {
            $normalized['reports'] = array_values(array_slice(array_map(
                static fn (array $row): array => [
                    'year' => trim((string) ($row['year'] ?? '')),
                    'fileName' => isset($row['fileName']) ? trim((string) $row['fileName']) : null,
                    'fileUrl' => isset($row['fileUrl']) ? trim((string) $row['fileUrl']) : null,
                ],
                $normalized['reports']
            ), 0, 12));
        }

        if (isset($normalized['momReports']) && is_array($normalized['momReports'])) {
            $normalized['momReports'] = array_values(array_slice(array_map(
                static fn (array $row): array => [
                    'year' => trim((string) ($row['year'] ?? '')),
                    'fileName' => isset($row['fileName']) ? trim((string) $row['fileName']) : null,
                    'fileUrl' => isset($row['fileUrl']) ? trim((string) $row['fileUrl']) : null,
                ],
                $normalized['momReports']
            ), 0, 12));
        }

        if (isset($normalized['documents']) && is_array($normalized['documents'])) {
            $normalized['documents'] = array_values(array_slice(array_map(
                static fn (array $row): array => [
                    'title' => trim((string) ($row['title'] ?? '')),
                    'fileName' => isset($row['fileName']) ? trim((string) $row['fileName']) : null,
                    'fileUrl' => isset($row['fileUrl']) ? trim((string) $row['fileUrl']) : null,
                    'pdfUrl' => isset($row['pdfUrl']) ? trim((string) $row['pdfUrl']) : null,
                    'imageUrl' => isset($row['imageUrl']) ? trim((string) $row['imageUrl']) : null,
                ],
                $normalized['documents']
            ), 0, 10));
        }

        return $this->normalizeNestedDisplayOrder($normalized);
    }

    private function normalizeNestedDisplayOrder(array $payload): array
    {
        foreach ($payload as $key => $value) {
            if (! is_array($value)) {
                continue;
            }

            if (array_is_list($value)) {
                $payload[$key] = array_values(array_map(
                    function (mixed $item, int $index): mixed {
                        if (! is_array($item)) {
                            return $item;
                        }

                        $item['displayOrder'] = $index + 1;

                        return $this->normalizeNestedDisplayOrder($item);
                    },
                    $value,
                    array_keys($value)
                ));

                continue;
            }

            $payload[$key] = $this->normalizeNestedDisplayOrder($value);
        }

        return $payload;
    }

    private function processAndStoreExamFiles(array $data, array $path = [], array &$uploadedManagedPaths = []): array
    {
        foreach ($data as $key => &$value) {
            $nextPath = [...$path, (string) $key];

            if (is_array($value)) {
                $value = $this->processAndStoreExamFiles($value, $nextPath, $uploadedManagedPaths);

                continue;
            }

            if (! $value instanceof UploadedFile) {
                continue;
            }

            $section = $this->resolveExamUploadSection($nextPath);
            $stored = $this->storeExamUpload($value, $section, $uploadedManagedPaths);
            $normalizedKey = Str::lower((string) $key);

            if ($this->isPdfFile($stored['url'])) {
                if (in_array($normalizedKey, ['file', 'file_url'], true)) {
                    $data['fileUrl'] = $stored['url'];
                    $value = null;
                } elseif ($this->isPdfUrlKey((string) $key)) {
                    $value = $stored['url'];
                } else {
                    $data['fileUrl'] = $stored['url'];
                    $value = null;
                }

                $data['fileName'] = $stored['name'];
            } else {
                $data['imageUrl'] = $stored['url'];
                $value = null;
            }
        }
        unset($value);

        if (array_key_exists('file', $data) && $data['file'] === null) {
            unset($data['file']);
        }

        return $data;
    }

    private function storeExamUpload(UploadedFile $file, string $section, array &$uploadedManagedPaths = []): array
    {
        $isPdf = $this->isPdfUpload($file);
        $relativeDirectory = ($isPdf ? 'pdfs/exam' : 'images/exam').($section !== '' ? '/'.$section : '');
        $absoluteDirectory = public_path($relativeDirectory);

        File::ensureDirectoryExists($absoluteDirectory);

        $extension = strtolower($file->getClientOriginalExtension() ?: ($isPdf ? 'pdf' : 'bin'));
        $storedName = Str::uuid().'.'.$extension;
        $file->move($absoluteDirectory, $storedName);

        $url = '/'.$relativeDirectory.'/'.$storedName;
        $uploadedManagedPaths[] = $url;

        return [
            'url' => $url,
            'name' => $file->getClientOriginalName(),
        ];
    }

    private function resolveExamUploadSection(array $path): string
    {
        foreach ($path as $segment) {
            $normalized = Str::of((string) $segment)->lower()->replaceMatches('/[^a-z]/', '')->toString();

            $mapped = match ($normalized) {
                'syllabus' => 'syllabus',
                'timetable' => 'timetable',
                'questionpapers' => 'question-papers',
                'samplepapers' => 'sample-papers',
                'results' => 'results',
                'notices' => 'notices',
                default => null,
            };

            if ($mapped !== null) {
                return $mapped;
            }
        }

        return 'misc';
    }

    private function normalizeExamPayload(array $data): array
    {
        return [
            'syllabus' => array_values(is_array($data['syllabus'] ?? null) ? $data['syllabus'] : []),
            'timetable' => array_values(is_array($data['timetable'] ?? null) ? $data['timetable'] : []),
            'questionPapers' => array_values(is_array($data['questionPapers'] ?? null) ? $data['questionPapers'] : []),
            'samplePapers' => array_values(is_array($data['samplePapers'] ?? null) ? $data['samplePapers'] : []),
            'results' => array_values(is_array($data['results'] ?? null) ? $data['results'] : []),
            'notices' => array_values(is_array($data['notices'] ?? null) ? $data['notices'] : []),
            'updatedAt' => now()->toIso8601String(),
        ];
    }

    private function deleteObsoleteExamFiles(?array $oldData, array $newData): void
    {
        $oldPaths = $this->extractExamManagedFilePaths($oldData);
        $newPaths = $this->extractExamManagedFilePaths($newData);
        $obsolete = array_values(array_diff($oldPaths, $newPaths));

        $this->deletePublicFiles($obsolete);
    }

    private function deleteExamFilesFromPayload(?array $payload): void
    {
        $paths = $this->extractExamManagedFilePaths($payload);
        $this->deletePublicFiles($paths);
    }

    /**
     * @return array<int, string>
     */
    private function extractExamManagedFilePaths(mixed $value): array
    {
        if ($value === null) {
            return [];
        }

        if (is_string($value)) {
            $path = parse_url($value, PHP_URL_PATH);
            $candidate = is_string($path) && $path !== '' ? $path : $value;
            $normalized = '/'.ltrim(str_replace('\\', '/', $candidate), '/');

            if (Str::startsWith($normalized, ['/pdfs/exam/', '/pdfs/Exam/', '/images/exam/', '/images/Exam/'])) {
                return [$normalized];
            }

            return [];
        }

        if (is_array($value)) {
            $collected = [];
            foreach ($value as $entry) {
                $collected = array_merge($collected, $this->extractExamManagedFilePaths($entry));
            }

            return array_values(array_unique($collected));
        }

        return [];
    }

    private function processAndStoreStudentCareerFiles(array $data, string $section, array &$uploadedManagedPaths = []): array
    {
        foreach ($data as $key => &$value) {
            if (is_array($value)) {
                $value = $this->processAndStoreStudentCareerFiles($value, $section, $uploadedManagedPaths);

                continue;
            }

            if (! $value instanceof UploadedFile) {
                continue;
            }

            $stored = $this->storeStudentCareerUpload($value, $section, $uploadedManagedPaths);
            $normalizedKey = Str::lower((string) $key);

            if ($this->isPdfFile($stored['url'])) {
                if (in_array($normalizedKey, ['file', 'file_url'], true)) {
                    $data['fileUrl'] = $stored['url'];
                    $value = null;
                } elseif ($this->isPdfUrlKey((string) $key)) {
                    $value = $stored['url'];
                } else {
                    $data['fileUrl'] = $stored['url'];
                    $value = null;
                }
                $data['fileName'] = $stored['name'];
            } else {
                if (in_array($normalizedKey, ['image', 'imageurl', 'img', 'himg', 'cimg', 'fimg'], true)) {
                    $value = $stored['url'];
                } else {
                    $data['imageUrl'] = $stored['url'];
                    $value = null;
                }
            }
        }
        unset($value);

        if (array_key_exists('file', $data) && $data['file'] === null) {
            unset($data['file']);
        }

        return $data;
    }

    private function storeStudentCareerUpload(UploadedFile $file, string $section, array &$uploadedManagedPaths = []): array
    {
        $isPdf = $this->isPdfUpload($file);
        $folderName = $this->resolveStudentCareerFolderName($section);
        $relativeDirectory = ($isPdf ? 'pdfs/' : 'images/').$folderName;
        $absoluteDirectory = public_path($relativeDirectory);

        File::ensureDirectoryExists($absoluteDirectory);

        $extension = strtolower($file->getClientOriginalExtension() ?: ($isPdf ? 'pdf' : 'bin'));
        $storedName = Str::uuid().'.'.$extension;
        $file->move($absoluteDirectory, $storedName);

        $url = '/'.$relativeDirectory.'/'.$storedName;
        $uploadedManagedPaths[] = $url;

        return [
            'url' => $url,
            'name' => $file->getClientOriginalName(),
        ];
    }

    private function resolveStudentCareerFolderName(string $section): string
    {
        if ($section === 'training') {
            return 'Training & Placement/Training';
        }

        if ($section === 'placement') {
            return 'Training & Placement/Placement';
        }

        if ($section === 'e-cell') {
            return 'Training & Placement/e-cell';
        }

        if ($section === 'iiic') {
            return 'Training & Placement/iiic';
        }

        $preferredFolder = 'StudentLife/'.(self::STUDENT_CAREER_SECTION_FOLDERS[$section] ?? Str::title(str_replace('-', ' ', $section)));
        $existingFolder = $this->findExistingStudentCareerFolder($section, $preferredFolder);

        return $existingFolder ?? $preferredFolder;
    }

    private function findExistingStudentCareerFolder(string $section, string $preferredFolder): ?string
    {
        $existingFolders = [];
        foreach ([public_path('images/StudentLife'), public_path('pdfs/StudentLife')] as $baseDirectory) {
            if (! File::isDirectory($baseDirectory)) {
                continue;
            }

            foreach (File::directories($baseDirectory) as $directory) {
                $existingFolders[] = 'StudentLife/'.basename($directory);
            }
        }

        $existingFolders = array_values(array_unique(array_filter($existingFolders)));
        if ($existingFolders === []) {
            return null;
        }

        $targetSlugs = array_values(array_unique(array_filter([
            Str::slug($section),
            Str::slug($preferredFolder),
        ])));

        foreach ($existingFolders as $folderName) {
            if (in_array(Str::slug($folderName), $targetSlugs, true)) {
                return $folderName;
            }
        }

        return null;
    }

    private function processAndStoreCommitteesFiles(array $data, string $section, array &$uploadedManagedPaths = []): array
    {
        foreach ($data as $key => &$value) {
            if (is_array($value)) {
                $value = $this->processAndStoreCommitteesFiles($value, $section, $uploadedManagedPaths);

                continue;
            }

            if (! $value instanceof UploadedFile) {
                continue;
            }

            $stored = $this->storeCommitteesUpload($value, $section, $uploadedManagedPaths);
            $normalizedKey = Str::lower((string) $key);

            if ($this->isPdfFile($stored['url'])) {
                if (Str::lower((string) $key) === 'file') {
                    $data['fileUrl'] = $stored['url'];
                    $value = null;
                } elseif ($this->isPdfUrlKey((string) $key)) {
                    $value = $stored['url'];
                } else {
                    $data['fileUrl'] = $stored['url'];
                    $value = null;
                }
                $data['fileName'] = $stored['name'];
            } else {
                if ($normalizedKey === 'imageurl') {
                    $value = $stored['url'];
                } elseif (in_array($normalizedKey, ['image', 'img'], true)) {
                    $data['imageUrl'] = $stored['url'];
                    $value = null;
                } else {
                    $data['imageUrl'] = $stored['url'];
                    $value = null;
                }
            }
        }
        unset($value);

        if (array_key_exists('file', $data) && $data['file'] === null) {
            unset($data['file']);
        }

        return $data;
    }

    private function storeCommitteesUpload(UploadedFile $file, string $section, array &$uploadedManagedPaths = []): array
    {
        $isPdf = $this->isPdfUpload($file);
        $folderName = $this->resolveCommitteesFolderName($section);
        $relativeDirectory = ($isPdf ? 'pdfs/Committees/' : 'images/Committees/').$folderName;
        $absoluteDirectory = public_path($relativeDirectory);

        File::ensureDirectoryExists($absoluteDirectory);

        $extension = strtolower($file->getClientOriginalExtension() ?: ($isPdf ? 'pdf' : 'bin'));
        $storedName = Str::uuid().'.'.$extension;
        $file->move($absoluteDirectory, $storedName);

        $url = '/'.$relativeDirectory.'/'.$storedName;
        $uploadedManagedPaths[] = $url;

        return [
            'url' => $url,
            'name' => $file->getClientOriginalName(),
        ];
    }

    private function resolveCommitteesFolderName(string $section): string
    {
        $preferredFolder = self::COMMITTEES_SECTION_FOLDERS[$section] ?? Str::title(str_replace('-', ' ', $section));
        $existingFolder = $this->findExistingCommitteesFolder($section, $preferredFolder);

        return $existingFolder ?? $preferredFolder;
    }

    private function findExistingCommitteesFolder(string $section, string $preferredFolder): ?string
    {
        $existingFolders = [];
        foreach ([public_path('images/Committees'), public_path('pdfs/Committees')] as $baseDirectory) {
            if (! File::isDirectory($baseDirectory)) {
                continue;
            }

            foreach (File::directories($baseDirectory) as $directory) {
                $existingFolders[] = basename($directory);
            }
        }

        $existingFolders = array_values(array_unique(array_filter($existingFolders)));
        if ($existingFolders === []) {
            return null;
        }

        $targetSlugs = array_values(array_unique(array_filter([
            Str::slug($section),
            Str::slug($preferredFolder),
        ])));

        foreach ($existingFolders as $folderName) {
            if (in_array(Str::slug($folderName), $targetSlugs, true)) {
                return $folderName;
            }
        }

        return null;
    }

    private function processAndStoreFooterFiles(array $data, string $section, array &$uploadedManagedPaths = []): array
    {
        foreach ($data as $key => &$value) {
            if (is_array($value)) {
                $value = $this->processAndStoreFooterFiles($value, $section, $uploadedManagedPaths);

                continue;
            }

            if (! $value instanceof UploadedFile) {
                continue;
            }

            $stored = $this->storeFooterUpload($value, $section, $uploadedManagedPaths);
            $normalizedKey = Str::lower((string) $key);

            if (in_array($normalizedKey, ['file', 'pdf', 'pdf_file'], true)) {
                $data['href'] = $stored['url'];
                $value = null;
            } elseif ($this->isPdfUrlKey((string) $key)) {
                $value = $stored['url'];
            } else {
                $data['href'] = $stored['url'];
                $value = null;
            }

            $data['fileName'] = $stored['name'];
        }
        unset($value);

        if (array_key_exists('file', $data) && $data['file'] === null) {
            unset($data['file']);
        }

        return $data;
    }

    private function storeFooterUpload(UploadedFile $file, string $section, array &$uploadedManagedPaths = []): array
    {
        $folderName = self::FOOTER_SECTION_FOLDERS[$section] ?? Str::title(str_replace('-', ' ', $section));
        $relativeDirectory = 'pdfs/Facilities/FOOTER/'.$folderName;
        $absoluteDirectory = public_path($relativeDirectory);

        File::ensureDirectoryExists($absoluteDirectory);

        $extension = strtolower($file->getClientOriginalExtension() ?: 'pdf');
        $storedName = Str::uuid().'.'.$extension;
        $file->move($absoluteDirectory, $storedName);

        $url = '/'.$relativeDirectory.'/'.$storedName;
        $uploadedManagedPaths[] = $url;

        return [
            'url' => $url,
            'name' => $file->getClientOriginalName(),
        ];
    }

    private function deleteObsoleteFooterFiles(?array $oldData, array $newData): void
    {
        $oldPaths = $this->extractFooterManagedFilePaths($oldData);
        $newPaths = $this->extractFooterManagedFilePaths($newData);
        $obsolete = array_values(array_diff($oldPaths, $newPaths));

        $this->deletePublicFiles($obsolete);
    }

    private function deleteFooterFilesFromPayload(?array $payload): void
    {
        $paths = $this->extractFooterManagedFilePaths($payload);
        $this->deletePublicFiles($paths);
    }

    /**
     * @return array<int, string>
     */
    private function extractFooterManagedFilePaths(mixed $value): array
    {
        if ($value === null) {
            return [];
        }

        if (is_string($value)) {
            $path = parse_url($value, PHP_URL_PATH);
            $candidate = is_string($path) && $path !== '' ? $path : $value;
            $normalized = '/'.ltrim(str_replace('\\', '/', $candidate), '/');

            if (Str::startsWith($normalized, ['/pdfs/Facilities/FOOTER/'])) {
                return [$normalized];
            }

            return [];
        }

        if (is_array($value)) {
            $collected = [];
            foreach ($value as $entry) {
                $collected = array_merge($collected, $this->extractFooterManagedFilePaths($entry));
            }

            return array_values(array_unique($collected));
        }

        return [];
    }

    private function deleteObsoleteStudentCareerFiles(?array $oldData, array $newData): void
    {
        $oldPaths = $this->extractStudentCareerManagedFilePaths($oldData);
        $newPaths = $this->extractStudentCareerManagedFilePaths($newData);
        $obsolete = array_values(array_diff($oldPaths, $newPaths));

        $this->deletePublicFiles($obsolete);
    }

    private function deleteStudentCareerFilesFromPayload(?array $payload): void
    {
        $paths = $this->extractStudentCareerManagedFilePaths($payload);
        $this->deletePublicFiles($paths);
    }

    private function deleteObsoleteCommitteesFiles(?array $oldData, array $newData): void
    {
        $oldPaths = $this->extractCommitteesManagedFilePaths($oldData);
        $newPaths = $this->extractCommitteesManagedFilePaths($newData);
        $obsolete = array_values(array_diff($oldPaths, $newPaths));

        $this->deletePublicFiles($obsolete);
    }

    private function deleteCommitteesFilesFromPayload(?array $payload): void
    {
        $paths = $this->extractCommitteesManagedFilePaths($payload);
        $this->deletePublicFiles($paths);
    }

    /**
     * @return array<int, string>
     */
    private function extractStudentCareerManagedFilePaths(mixed $value): array
    {
        if ($value === null) {
            return [];
        }

        if (is_string($value)) {
            $path = parse_url($value, PHP_URL_PATH);
            $candidate = is_string($path) && $path !== '' ? $path : $value;
            $normalized = '/'.ltrim(str_replace('\\', '/', $candidate), '/');

            if (Str::startsWith($normalized, [
                '/images/StudentLife/',
                '/pdfs/StudentLife/',
                '/images/Training&Placements/',
                '/pdfs/Training&Placements/',
                '/images/Training & Placement/',
                '/pdfs/Training & Placement/',
            ])) {
                return [$normalized];
            }

            return [];
        }

        if (is_array($value)) {
            $collected = [];
            foreach ($value as $entry) {
                $collected = array_merge($collected, $this->extractStudentCareerManagedFilePaths($entry));
            }

            return array_values(array_unique($collected));
        }

        return [];
    }

    /**
     * @return array<int, string>
     */
    private function extractCommitteesManagedFilePaths(mixed $value): array
    {
        if ($value === null) {
            return [];
        }

        if (is_string($value)) {
            $path = parse_url($value, PHP_URL_PATH);
            $candidate = is_string($path) && $path !== '' ? $path : $value;
            $normalized = '/'.ltrim(str_replace('\\', '/', $candidate), '/');

            if (Str::startsWith($normalized, ['/images/Committees/', '/pdfs/Committees/'])) {
                return [$normalized];
            }

            return [];
        }

        if (is_array($value)) {
            $collected = [];
            foreach ($value as $entry) {
                $collected = array_merge($collected, $this->extractCommitteesManagedFilePaths($entry));
            }

            return array_values(array_unique($collected));
        }

        return [];
    }

    private function validateAboutPayload(Request $request, string $section): void
    {
        $request->validate(match ($section) {
            'overview' => [
                'paragraphs' => ['required', 'array', 'size:3'],
                'paragraphs.*' => ['required', 'string', 'max:900'],
                'accreditation' => ['required', 'array', 'min:4', 'max:6'],
                'accreditation.*' => ['required', 'string', 'max:80'],
                'facts' => ['required', 'array', 'size:4'],
                'facts.*.label' => ['required', 'string', 'max:20'],
                'facts.*.value' => ['required', 'string', 'max:15'],
            ],
            'president-desk' => [
                'intro' => ['required', 'array'],
                'intro.name' => ['required', 'string', 'max:50'],
                'intro.role' => ['required', 'string', 'max:90'],
                'intro.highlightQuote' => ['required', 'string', 'max:220'],
                'intro.closingQuote' => ['required', 'string', 'max:380'],
                'intro.image' => ['nullable'],
                'messageParagraphs' => ['required', 'array', 'min:3', 'max:4'],
                'messageParagraphs.*' => ['required', 'string', 'max:850'],
            ],
            'principal-desk' => [
                'intro' => ['required', 'array'],
                'intro.name' => ['required', 'string', 'max:50'],
                'intro.role' => ['required', 'string', 'max:80'],
                'intro.highlightQuote' => ['required', 'string', 'max:260'],
                'intro.closingQuote' => ['required', 'string', 'max:420'],
                'intro.image' => ['nullable'],
                'messageParagraphs' => ['required', 'array', 'min:4', 'max:5'],
                'messageParagraphs.*' => ['required', 'string', 'max:950'],
                'profileDetails' => ['required', 'array', 'size:3'],
                'profileDetails.*.qualification' => ['required', 'string', 'max:20'],
                'profileDetails.*.experience' => ['required', 'string', 'max:20'],
                'profileDetails.*.affiliation' => ['required', 'string', 'max:80'],
                'highlightsCards' => ['required', 'array', 'size:4'],
                'highlightsCards.*.value' => ['required', 'string', 'max:25'],
                'highlightsCards.*.label' => ['required', 'string', 'max:35'],
            ],
            'governing-council' => [
                'chairman' => ['required', 'array'],
                'chairman.role' => ['required', 'string', 'max:25'],
                'chairman.name' => ['required', 'string', 'max:70'],
                'chairman.description' => ['required', 'string', 'max:90'],
                'councilMembers' => ['required', 'array', 'min:8', 'max:15'],
                'councilMembers.*.role' => ['required', 'string', 'max:25'],
                'councilMembers.*.name' => ['required', 'string', 'max:70'],
                'councilMembers.*.description' => ['required', 'string', 'max:90'],
            ],
            'org-structure' => [
                'orgIntro' => ['nullable', 'string', 'max:220'],
                'orgChartImage' => ['nullable'],
                'orgNodes' => ['required', 'array', 'min:4', 'max:48'],
                'orgNodes.*.name' => ['required', 'string', 'max:50'],
                'orgNodes.*.title' => ['required', 'string', 'max:60'],
                'orgNodes.*.parent' => ['nullable', 'string', 'max:50'],
                'orgNodes.*.displayOrder' => ['nullable', 'integer', 'min:1'],
            ],
            'administration' => [
                'adminCards' => ['required', 'array', 'min:2', 'max:4'],
                'adminCards.*.name' => ['required', 'string', 'max:50'],
                'adminCards.*.role' => ['required', 'string', 'max:40'],
                'adminCards.*.email' => ['required', 'email', 'max:80'],
                'adminCards.*.image' => ['nullable'],
            ],
            'strategic-plan' => [
                'documents' => ['required', 'array', 'min:5', 'max:8'],
                'documents.*.label' => ['required', 'string', 'max:60'],
                'documents.*.year' => ['required', 'string', 'max:20'],
                'documents.*.fileUrl' => ['nullable'],
            ],
            'code-of-conduct' => [
                'conductSections' => ['required', 'array', 'size:3'],
                'conductSections.*.title' => ['required', 'string', 'max:45'],
                'conductSections.*.description' => ['required', 'string', 'max:180'],
                'conductSections.*.rules' => ['required', 'array', 'min:2', 'max:6'],
                'conductSections.*.rules.*.title' => ['required', 'string', 'max:35'],
                'conductSections.*.rules.*.description' => ['required', 'string', 'max:360'],
            ],
            default => [
                'slug' => [
                    Rule::in([
                        'overview',
                        'president-desk',
                        'principal-desk',
                        'governing-council',
                        'org-structure',
                        'administration',
                        'strategic-plan',
                        'code-of-conduct',
                    ]),
                ],
            ],
        });
    }

    private function normalizeAboutPayload(string $section, array $data): array
    {
        $normalized = $data;
        $normalized['slug'] = $section;
        $normalized['updatedAt'] = now()->toIso8601String();

        $withMeta = static function (array $rows): array {
            return array_values(array_map(
                static function (array $row, int $index): array {
                    $row['displayOrder'] = (int) ($row['displayOrder'] ?? ($index + 1));
                    $row['isActive'] = array_key_exists('isActive', $row) ? (bool) $row['isActive'] : true;

                    return $row;
                },
                $rows,
                array_keys($rows)
            ));
        };

        if (isset($normalized['facts']) && is_array($normalized['facts'])) {
            $normalized['facts'] = $withMeta($normalized['facts']);
        }

        if (isset($normalized['messageParagraphs']) && is_array($normalized['messageParagraphs'])) {
            $normalized['messageParagraphs'] = array_values(array_map('trim', $normalized['messageParagraphs']));
        }

        if (isset($normalized['profileDetails']) && is_array($normalized['profileDetails'])) {
            $normalized['profileDetails'] = $withMeta($normalized['profileDetails']);
        }

        if (isset($normalized['highlightsCards']) && is_array($normalized['highlightsCards'])) {
            $normalized['highlightsCards'] = $withMeta($normalized['highlightsCards']);
        }

        if (isset($normalized['councilMembers']) && is_array($normalized['councilMembers'])) {
            $normalized['councilMembers'] = $withMeta($normalized['councilMembers']);
        }

        if (isset($normalized['orgNodes']) && is_array($normalized['orgNodes'])) {
            $normalized['orgNodes'] = $withMeta($normalized['orgNodes']);
        }

        if (isset($normalized['adminCards']) && is_array($normalized['adminCards'])) {
            $normalized['adminCards'] = $withMeta($normalized['adminCards']);
        }

        if (isset($normalized['documents']) && is_array($normalized['documents'])) {
            $normalized['documents'] = $withMeta($normalized['documents']);
        }

        if (isset($normalized['conductSections']) && is_array($normalized['conductSections'])) {
            $normalized['conductSections'] = array_values(array_map(
                static function (array $sectionRow, int $index) use ($withMeta): array {
                    $sectionRow['displayOrder'] = (int) ($sectionRow['displayOrder'] ?? ($index + 1));
                    $sectionRow['isActive'] = array_key_exists('isActive', $sectionRow) ? (bool) $sectionRow['isActive'] : true;
                    $rules = is_array($sectionRow['rules'] ?? null) ? $sectionRow['rules'] : [];
                    $sectionRow['rules'] = $withMeta($rules);

                    return $sectionRow;
                },
                $normalized['conductSections'],
                array_keys($normalized['conductSections'])
            ));
        }

        if (isset($normalized['chairman']) && is_array($normalized['chairman'])) {
            $normalized['chairman']['displayOrder'] = (int) ($normalized['chairman']['displayOrder'] ?? 1);
            $normalized['chairman']['isActive'] = array_key_exists('isActive', $normalized['chairman'])
                ? (bool) $normalized['chairman']['isActive']
                : true;
        }

        if (isset($normalized['intro']) && is_array($normalized['intro'])) {
            $normalized['intro']['isActive'] = array_key_exists('isActive', $normalized['intro'])
                ? (bool) $normalized['intro']['isActive']
                : true;
        }

        return $normalized;
    }
}
