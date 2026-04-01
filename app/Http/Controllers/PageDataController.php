<?php

namespace App\Http\Controllers;

use App\Models\PageData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class PageDataController extends Controller
{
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

    /**
     * Mapping of research section slugs to existing folder names in public/images/Research and public/pdfs/Research.
     */
    private const RESEARCH_SECTION_FOLDERS = [
        'research-intro' => 'Introduction',
        'funded-research' => 'Funded_Research',
        'publications' => 'Publications(Journals-Conf.-Book)',
        'patents' => 'Patents',
        'consultancy' => 'Consultancy Projects',
        'research-facility' => 'Research Faculity',
        'iic' => 'IIC',
        'nirf' => 'NIRF',
        'downloads' => 'Downloads',
    ];

    public function getPageData(string $slug): JsonResponse
    {
        $pageData = PageData::where('slug', $slug)->first();

        if (! $pageData) {
            return response()->json([
                'status' => 'success',
                'data' => [],
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => $pageData->data,
        ]);
    }

    public function updatePageData(Request $request, string $slug): JsonResponse
    {
        $payload = $request->except(['_token', '_method']);
        $aboutSection = null;
        $existingAboutData = null;
        $researchSection = null;
        $existingResearchData = null;
        $existingManagedPaths = [];
        $data = null;

        if (Str::startsWith($slug, 'about/')) {
            $aboutSection = Str::after($slug, 'about/');
            $existingRecord = PageData::query()->where('slug', $slug)->first();
            $existingAboutData = is_array($existingRecord?->data) ? $existingRecord->data : null;
            $existingManagedPaths = $this->extractAboutManagedFilePaths($existingAboutData);
        } elseif (Str::startsWith($slug, 'research/')) {
            $researchSection = Str::after($slug, 'research/');
            $existingRecord = PageData::query()->where('slug', $slug)->first();
            $existingResearchData = is_array($existingRecord?->data) ? $existingRecord->data : null;
            $existingManagedPaths = $this->extractResearchManagedFilePaths($existingResearchData);
        }

        try {
            if ($researchSection !== null) {
                $data = $this->processAndStoreResearchFiles($payload, $researchSection);
            } else {
                $data = $this->processAndStoreFiles($payload, "pages/{$slug}", $aboutSection);
            }

            if ($aboutSection !== null) {
                $this->validateAboutPayload($request->replace($data), $aboutSection);
                $data = $this->normalizeAboutPayload($aboutSection, $data);
            } elseif ($researchSection !== null) {
                $this->validateResearchPayload($request->replace($data), $researchSection);
                $data = $this->normalizeResearchPayload($researchSection, $data);
            }

            $pageData = PageData::updateOrCreate(
                ['slug' => $slug],
                ['data' => $data]
            );

            if ($aboutSection !== null) {
                $this->deleteObsoleteAboutFiles($existingAboutData, $data);
            } elseif ($researchSection !== null) {
                $this->deleteObsoleteResearchFiles($existingResearchData, $data);
            }

            return response()->json([
                'status' => 'success',
                'data' => $pageData->data,
            ]);
        } catch (Throwable $e) {
            if (is_array($data)) {
                $newManagedPaths = $aboutSection !== null
                    ? $this->extractAboutManagedFilePaths($data)
                    : ($researchSection !== null ? $this->extractResearchManagedFilePaths($data) : []);

                $createdDuringRequest = array_values(array_diff($newManagedPaths, $existingManagedPaths));
                $this->deletePublicFiles($createdDuringRequest);
            }

            throw $e;
        }
    }

    public function getAboutData(string $slug): JsonResponse
    {
        return $this->getPageData($this->toAboutSlug($slug));
    }

    public function updateAboutData(Request $request, string $slug): JsonResponse
    {
        return $this->updatePageData($request, $this->toAboutSlug($slug));
    }

    public function destroyAboutData(string $slug): JsonResponse
    {
        return $this->destroyPageData($this->toAboutSlug($slug));
    }

    public function destroyPageData(string $slug): JsonResponse
    {
        $existing = PageData::query()->where('slug', $slug)->first();

        if ($existing === null) {
            return response()->json([
                'status' => 'success',
                'message' => 'Page section removed successfully.',
            ]);
        }

        $data = is_array($existing->data) ? $existing->data : null;

        if (Str::startsWith($slug, 'about/')) {
            $this->deleteAboutFilesFromPayload($data);
        } elseif (Str::startsWith($slug, 'research/')) {
            $this->deleteResearchFilesFromPayload($data);
        }

        $existing->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Page section removed successfully.',
        ]);
    }

    private function processAndStoreFiles(array $data, string $folderPath, ?string $aboutSection = null): array
    {
        foreach ($data as $key => &$value) {
            if (is_array($value)) {
                $value = $this->processAndStoreFiles($value, $folderPath, $aboutSection);
            } elseif ($value instanceof UploadedFile) {
                if ($aboutSection !== null) {
                    $stored = $this->storeAboutUpload($value, $aboutSection);
                    $value = $stored['url'];

                    if ($this->isPdfFile($value)) {
                        $data['fileName'] = $stored['name'];
                    }
                } else {
                    $fileName = Str::uuid().'.'.$value->getClientOriginalExtension();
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

    private function storeAboutUpload(UploadedFile $file, string $section): array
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
        $storedName = Str::uuid().'.'.$extension;
        $file->move($absoluteDirectory, $storedName);

        return [
            'url' => '/'.$relativeDirectory.'/'.$storedName,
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

    private function processAndStoreResearchFiles(array $data, string $researchSection): array
    {
        foreach ($data as $key => &$value) {
            if (is_array($value)) {
                $value = $this->processAndStoreResearchFiles($value, $researchSection);

                continue;
            }

            if (! $value instanceof UploadedFile) {
                continue;
            }

            $stored = $this->storeResearchUpload($value, $researchSection);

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

    private function storeResearchUpload(UploadedFile $file, string $section): array
    {
        $isPdf = $this->isPdfUpload($file);
        $folderName = self::RESEARCH_SECTION_FOLDERS[$section] ?? Str::title(str_replace('-', ' ', $section));
        $relativeDirectory = ($isPdf ? 'pdfs/Research/' : 'images/Research/').$folderName;
        $absoluteDirectory = public_path($relativeDirectory);

        File::ensureDirectoryExists($absoluteDirectory);

        $extension = strtolower($file->getClientOriginalExtension() ?: ($isPdf ? 'pdf' : 'bin'));
        $storedName = Str::uuid().'.'.$extension;
        $file->move($absoluteDirectory, $storedName);

        return [
            'url' => '/'.$relativeDirectory.'/'.$storedName,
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

        return $normalized;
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
