<?php

namespace App\Http\Controllers;

use App\Http\Traits\HasPagination;
use App\Models\BestPracticeUpload;
use App\Support\ProjectUploads;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class BestPracticeUploadController extends Controller
{
    use HasPagination;

    public function index(): JsonResponse
    {
        $query = BestPracticeUpload::query()->latest();
        $result = $this->paginateQuery($query);

        if (is_array($result)) {
            return response()->json(['data' => $result]);
        }

        return response()->json([
            'data' => $result->items(),
            'meta' => [
                'current_page' => $result->currentPage(),
                'last_page' => $result->lastPage(),
                'per_page' => $result->perPage(),
                'total' => $result->total(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'pdf' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        /** @var UploadedFile $pdf */
        $pdf = $validated['pdf'];
        $mimeType = $pdf->getClientMimeType() ?: 'application/pdf';
        $size = $pdf->getSize();
        $storedName = ProjectUploads::store($pdf);

        $item = BestPracticeUpload::query()->create([
            'title' => trim($validated['title']),
            'pdf_name' => $storedName,
            'pdf_mime_type' => $mimeType,
            'pdf_size' => $size,
        ]);

        return response()->json([
            'message' => 'Best Practice uploaded successfully.',
            'data' => $item,
        ], 201);
    }

    public function update(Request $request, BestPracticeUpload $bestPracticeUpload): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        $attributes = [
            'title' => trim($validated['title']),
        ];

        if ($request->file('pdf') instanceof UploadedFile) {
            /** @var UploadedFile $pdf */
            $pdf = $request->file('pdf');
            $mimeType = $pdf->getClientMimeType() ?: 'application/pdf';
            $size = $pdf->getSize();
            ProjectUploads::deleteAny($bestPracticeUpload->pdf_name);
            $storedName = ProjectUploads::store($pdf);

            $attributes['pdf_name'] = $storedName;
            $attributes['pdf_mime_type'] = $mimeType;
            $attributes['pdf_size'] = $size;
        }

        $bestPracticeUpload->update($attributes);

        return response()->json([
            'message' => 'Best Practice updated successfully.',
            'data' => $bestPracticeUpload->fresh(),
        ]);
    }

    public function destroy(BestPracticeUpload $bestPracticeUpload): JsonResponse
    {
        ProjectUploads::deleteAny($bestPracticeUpload->pdf_name);
        $bestPracticeUpload->delete();

        return response()->json([
            'message' => 'Best Practice removed successfully.',
        ]);
    }

    public function pdf(BestPracticeUpload $bestPracticeUpload): Response
    {
        $content = ProjectUploads::read($bestPracticeUpload->pdf_name);
        abort_if($content === null, 404);

        $fileName = $this->safeInlineFilename($bestPracticeUpload->pdf_name);

        return response($content, 200, [
            'Content-Type' => $bestPracticeUpload->pdf_mime_type ?: 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$fileName.'"',
            'Content-Length' => (string) strlen($content),
            'Cache-Control' => 'public, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function safeInlineFilename(string $name): string
    {
        $clean = Str::of($name)
            ->replaceMatches('/[^A-Za-z0-9._-]+/', '_')
            ->trim('_')
            ->value();

        return Str::endsWith(Str::lower($clean), '.pdf') ? $clean : "{$clean}.pdf";
    }
}
