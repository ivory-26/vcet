<?php

namespace App\Http\Controllers;

use App\Models\PageData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageDataController extends Controller
{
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

        $data = $this->processAndStoreFiles($payload, "pages/{$slug}");

        if (Str::startsWith($slug, 'about/')) {
            $section = Str::after($slug, 'about/');
            $this->validateAboutPayload($request, $section);
            $data = $this->normalizeAboutPayload($section, $data);
        }

        $pageData = PageData::updateOrCreate(
            ['slug' => $slug],
            ['data' => $data]
        );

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
        PageData::where('slug', $this->toAboutSlug($slug))->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'About section deleted successfully.',
        ]);
    }

    private function processAndStoreFiles(array $data, string $folderPath): array
    {
        foreach ($data as $key => &$value) {
            if (is_array($value)) {
                $value = $this->processAndStoreFiles($value, $folderPath);
            } elseif ($value instanceof \Illuminate\Http\UploadedFile) {
                $fileName = Str::uuid() . '.' . $value->getClientOriginalExtension();
                $path = $value->storeAs($folderPath, $fileName, 'public');

                $value = [
                    'url' => '/storage/' . $path,
                    'name' => $value->getClientOriginalName(),
                ];
            }
        }

        foreach ($data as $key => &$value) {
            if (is_array($value) && isset($value['file']) && is_array($value['file']) && isset($value['file']['url'])) {
                $value['fileUrl'] = $value['file']['url'];
                $value['fileName'] = $value['file']['name'];
                unset($value['file']);
            }
        }

        return $data;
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
                'intro.image' => ['nullable', 'string', 'max:220'],
                'messageParagraphs' => ['required', 'array', 'min:3', 'max:4'],
                'messageParagraphs.*' => ['required', 'string', 'max:850'],
            ],
            'principal-desk' => [
                'intro' => ['required', 'array'],
                'intro.name' => ['required', 'string', 'max:50'],
                'intro.role' => ['required', 'string', 'max:80'],
                'intro.highlightQuote' => ['required', 'string', 'max:260'],
                'intro.closingQuote' => ['required', 'string', 'max:420'],
                'intro.image' => ['nullable', 'string', 'max:220'],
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
                'orgChartImage' => ['nullable', 'string', 'max:220'],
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
                'adminCards.*.image' => ['nullable', 'string', 'max:220'],
            ],
            'strategic-plan' => [
                'documents' => ['required', 'array', 'min:5', 'max:8'],
                'documents.*.label' => ['required', 'string', 'max:60'],
                'documents.*.year' => ['required', 'string', 'max:20'],
                'documents.*.fileUrl' => ['nullable', 'string', 'max:220'],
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
