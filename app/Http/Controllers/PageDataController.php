<?php

namespace App\Http\Controllers;

use App\Models\PageData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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

    public function getPageData(string $slug): JsonResponse
    {
        $pageData = PageData::where('slug', $slug)->first();

        if (!$pageData) {
            return response()->json([
                'status' => 'success',
                'data' => []
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => $pageData->data
        ]);
    }

    public function updatePageData(Request $request, string $slug): JsonResponse
    {
        $payload = $request->except(['_token', '_method']);
        $aboutSection = null;
        $existingAboutData = null;

        if (Str::startsWith($slug, 'about/')) {
            $aboutSection = Str::after($slug, 'about/');
            $existingRecord = PageData::query()->where('slug', $slug)->first();
            $existingAboutData = is_array($existingRecord?->data) ? $existingRecord->data : null;
        }

        $data = $this->processAndStoreFiles($payload, "pages/{$slug}", $aboutSection);

        if ($aboutSection !== null) {
            $this->validateAboutPayload($request->replace($data), $aboutSection);
            $data = $this->normalizeAboutPayload($aboutSection, $data);
        }

        $pageData = PageData::updateOrCreate(
            ['slug' => $slug],
            ['data' => $data]
        );

        if ($aboutSection !== null) {
            $this->deleteObsoleteAboutFiles($existingAboutData, $data);
        }

        return response()->json([
            'status' => 'success',
            'data' => $pageData->data
        ]);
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
        $fullSlug = $this->toAboutSlug($slug);
        $existing = PageData::query()->where('slug', $fullSlug)->first();

        if ($existing !== null) {
            $this->deleteAboutFilesFromPayload($existing->data);
            $existing->delete();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'About section deleted successfully.',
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
                      $originalName = pathinfo($value->getClientOriginalName(), PATHINFO_FILENAME);
                      $safeName = Str::slug($originalName) ?: 'file';
                      $fileName = $safeName . '-' . substr(Str::uuid(), 0, 8) . '.' . $value->getClientOriginalExtension();
                    $path = $value->storeAs($folderPath, $fileName, 'public');

                    $value = [
                        'url' => '/storage/' . $path,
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
          $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
          $safeName = Str::slug($originalName) ?: 'file';
          $storedName = $safeName . '-' . substr(Str::uuid(), 0, 8) . '.' . $extension;
        $file->move($absoluteDirectory, $storedName);

        return [
            'url' => '/' . $relativeDirectory . '/' . $storedName,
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
            $normalized = '/' . ltrim(str_replace('\\', '/', $candidate), '/');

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
     * @param array<int, string> $paths
     */
    private function deletePublicFiles(array $paths): void
    {
        foreach ($paths as $path) {
            $fullPath = public_path(ltrim($path, '/'));

            if (!File::exists($fullPath)) {
                continue;
            }

            File::delete($fullPath);
        }
    }

    private function toAboutSlug(string $slug): string
    {
        return 'about/' . ltrim($slug, '/');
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
