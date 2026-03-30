<?php

namespace App\Http\Controllers;

use App\Models\Academic;
use App\Support\ProjectUploads;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    /**
     * Get academics data (public endpoint).
     */
    public function show(): JsonResponse
    {
        $academic = Academic::singleton();

        return response()->json([
            'data' => [
                'programBooklets' => $academic->program_booklets,
                'academicCalendars' => $academic->academic_calendars,
                'updatedAt' => $academic->updated_at?->toIso8601String(),
            ],
        ]);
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

        $academic->update([
            'program_booklets' => $programBooklets,
            'academic_calendars' => $academicCalendars,
        ]);

        $academic->refresh();

        return response()->json([
            'data' => [
                'programBooklets' => $academic->program_booklets,
                'academicCalendars' => $academic->academic_calendars,
                'updatedAt' => $academic->updated_at?->toIso8601String(),
            ],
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
            return [];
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
