<?php

namespace App\Http\Controllers;

use App\Http\Traits\InteractsWithPublicApiCache;
use App\Models\Academic;
use App\Support\ProjectUploads;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AcademicController extends Controller
{
    use InteractsWithPublicApiCache;

    /**
     * Get academics data (public endpoint).
     */
    public function show(Request $request): JsonResponse
    {
        return $this->publicCachedJson('academics.show', function (): array {
            $academic = Academic::singleton();

            return [
                'data' => [
                    'programBooklets' => $academic->program_booklets,
                    'academicCalendars' => $academic->academic_calendars,
                    'dean' => $academic->dean,
                    'obe' => $academic->obe,
                    'updatedAt' => $academic->updated_at?->toIso8601String(),
                ],
            ];
        }, $request);
    }

    /**
     * Update academics data (admin endpoint).
     */
    public function update(Request $request): JsonResponse
    {
        $academic = Academic::singleton();

        $programBooklets = $this->processDocumentList(
            $request,
            'programBooklets',
            $academic->getRawOriginal('program_booklets')
        );

        $academicCalendars = $this->processDocumentList(
            $request,
            'academicCalendars',
            $academic->getRawOriginal('academic_calendars')
        );

        $dean = $this->processDeanData(
            $request,
            $academic->getRawOriginal('dean')
        );

        $obe = $this->processObeData(
            $request,
            $academic->getRawOriginal('obe')
        );

        $academic->update([
            'program_booklets' => $programBooklets,
            'academic_calendars' => $academicCalendars,
            'dean' => $dean,
            'obe' => $obe,
        ]);
        $this->bustPublicApiCache();

        $academic->refresh();

        return response()->json([
            'data' => [
                'programBooklets' => $academic->program_booklets,
                'academicCalendars' => $academic->academic_calendars,
                'dean' => $academic->dean,
                'obe' => $academic->obe,
                'updatedAt' => $academic->updated_at?->toIso8601String(),
            ],
        ]);
    }

    /**
     * Process dean data from form.
     */
    private function processDeanData(Request $request, ?string $existingJson): ?array
    {
        $jsonData = $request->input('dean');

        if (! $jsonData) {
            // If no dean data submitted, preserve existing
            return json_decode($existingJson, true);
        }

        $data = is_string($jsonData) ? json_decode($jsonData, true) : $jsonData;
        if (! is_array($data)) {
            return json_decode($existingJson, true);
        }

        $existing = json_decode($existingJson, true) ?? [];

        $result = [
            'name' => $data['name'] ?? $existing['name'] ?? '',
            'qualification' => $data['qualification'] ?? $existing['qualification'] ?? '',
            'designation' => $data['designation'] ?? $existing['designation'] ?? '',
            'institution' => $data['institution'] ?? $existing['institution'] ?? '',
            'message' => $data['message'] ?? $existing['message'] ?? '',
            'imageFileName' => $existing['imageFileName'] ?? null,
        ];

        // Handle image deletion
        if (! empty($data['deleteImage'])) {
            if (! empty($existing['imageFileName'])) {
                $this->deleteImage(Academic::DEAN_IMAGE_PATH, $existing['imageFileName']);
            }
            $result['imageFileName'] = null;
        }

        // Handle image upload (takes priority over delete)
        $uploadedFile = $request->file('deanImage');
        if ($uploadedFile) {
            // Delete old image if exists
            if (! empty($existing['imageFileName'])) {
                $this->deleteImage(Academic::DEAN_IMAGE_PATH, $existing['imageFileName']);
            }

            // Store new image
            $result['imageFileName'] = $this->storeImage(
                $uploadedFile,
                Academic::DEAN_IMAGE_PATH
            );
        }

        return $result;
    }

    /**
     * Process OBE data from form.
     */
    private function processObeData(Request $request, ?string $existingJson): ?array
    {
        $jsonData = $request->input('obe');

        if (! $jsonData) {
            // If no OBE data submitted, preserve existing
            return json_decode($existingJson, true);
        }

        $data = is_string($jsonData) ? json_decode($jsonData, true) : $jsonData;
        if (! is_array($data)) {
            return json_decode($existingJson, true);
        }

        $existing = json_decode($existingJson, true) ?? [];

        $result = [
            'title' => $data['title'] ?? $existing['title'] ?? '',
            'description' => $data['description'] ?? $existing['description'] ?? '',
            'imageFileName' => $existing['imageFileName'] ?? null,
        ];

        // Handle image deletion
        if (! empty($data['deleteImage'])) {
            if (! empty($existing['imageFileName'])) {
                $this->deleteImage(Academic::OBE_IMAGE_PATH, $existing['imageFileName']);
            }
            $result['imageFileName'] = null;
        }

        // Handle image upload (takes priority over delete)
        $uploadedFile = $request->file('obeImage');
        if ($uploadedFile) {
            // Delete old image if exists
            if (! empty($existing['imageFileName'])) {
                $this->deleteImage(Academic::OBE_IMAGE_PATH, $existing['imageFileName']);
            }

            // Store new image
            $result['imageFileName'] = $this->storeImage(
                $uploadedFile,
                Academic::OBE_IMAGE_PATH
            );
        }

        return $result;
    }

    /**
     * Store an image file in the specified directory.
     */
    private function storeImage($file, string $relativePath): string
    {
        $directory = public_path($relativePath);

        // Ensure directory exists
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        // Generate unique filename while preserving extension
        $extension = $file->getClientOriginalExtension();
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $originalName);
        $fileName = $safeName.'_'.uniqid().'.'.$extension;

        // Move file to public directory
        $file->move($directory, $fileName);

        return $fileName;
    }

    /**
     * Delete an image file from the specified directory.
     */
    private function deleteImage(string $relativePath, string $fileName): void
    {
        $filePath = public_path($relativePath.'/'.$fileName);

        if (File::exists($filePath)) {
            File::delete($filePath);
        }
    }

    /**
     * Serve dean image (public endpoint).
     */
    public function deanImage(string $fileName): \Illuminate\Http\Response
    {
        $filePath = public_path(Academic::DEAN_IMAGE_PATH.'/'.$fileName);

        if (! File::exists($filePath)) {
            abort(404);
        }

        $mimeType = File::mimeType($filePath);
        $content = File::get($filePath);

        return response($content, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.$this->safeFileName($fileName).'"',
            'Content-Length' => (string) strlen($content),
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Serve OBE image (public endpoint).
     */
    public function obeImage(string $fileName): \Illuminate\Http\Response
    {
        $filePath = public_path(Academic::OBE_IMAGE_PATH.'/'.$fileName);

        if (! File::exists($filePath)) {
            abort(404);
        }

        $mimeType = File::mimeType($filePath);
        $content = File::get($filePath);

        return response($content, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.$this->safeFileName($fileName).'"',
            'Content-Length' => (string) strlen($content),
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Process a list of documents from form data.
     * Handles new file uploads and preserves existing files.
     */
    private function processDocumentList(Request $request, string $fieldName, ?string $existingJson): array
    {
        $existingDocs = json_decode($existingJson, true) ?? [];
        $existingByFileName = collect($existingDocs)->keyBy('fileName')->toArray();

        // Get the JSON data from the form
        $jsonData = $request->input($fieldName);

        if (! $jsonData) {
            return $existingDocs;
        }

        $items = is_string($jsonData) ? json_decode($jsonData, true) : $jsonData;
        if (! is_array($items)) {
            return [];
        }

        $result = [];
        $usedFileNames = [];

        foreach ($items as $index => $item) {
            $doc = [
                'title' => $item['title'] ?? '',
                'description' => $item['description'] ?? '',
                'year' => $item['year'] ?? null,
                'fileUrl' => $item['fileUrl'] ?? null,
                'fileName' => null,
            ];

            // Check for new file upload - Laravel parses nested array files as $fieldName.$index.file
            $uploadedFile = $request->file("{$fieldName}.{$index}.file");

            if ($uploadedFile) {
                // New file uploaded - store it in public/pdfs
                $storedName = ProjectUploads::store($uploadedFile);
                $doc['fileName'] = $storedName;
                $doc['fileUrl'] = null;
                $usedFileNames[] = $storedName;
            } elseif (! empty($item['fileName'])) {
                // Preserve existing file reference
                $doc['fileName'] = $item['fileName'];
                $doc['fileUrl'] = null;
                $usedFileNames[] = $item['fileName'];
            }

            $result[] = $doc;
        }

        // Clean up orphaned files (files that were removed from the list)
        foreach ($existingByFileName as $fileName => $oldDoc) {
            if ($fileName && ! in_array($fileName, $usedFileNames, true)) {
                ProjectUploads::deleteAny($fileName);
            }
        }

        return $result;
    }

    /**
     * Serve a PDF file from academics (public endpoint).
     */
    public function pdf(string $fileName): \Illuminate\Http\Response
    {
        $content = ProjectUploads::read($fileName);
        abort_if($content === null, 404);

        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$this->safeFileName($fileName).'"',
            'Content-Length' => (string) strlen($content),
            'Cache-Control' => 'public, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function safeFileName(string $name): string
    {
        $clean = preg_replace('/[^A-Za-z0-9._-]+/', '_', $name) ?: 'document';

        return str_ends_with(strtolower($clean), '.pdf') ? $clean : "{$clean}.pdf";
    }
}
