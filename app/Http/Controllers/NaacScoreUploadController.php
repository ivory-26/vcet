<?php

namespace App\Http\Controllers;

use App\Http\Traits\InteractsWithPublicApiCache;
use App\Http\Traits\HasPagination;
use App\Models\NaacScoreUpload;
use App\Support\ProjectUploads;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class NaacScoreUploadController extends Controller
{
    use InteractsWithPublicApiCache;
    use HasPagination;

    public function index(Request $request): JsonResponse
    {
        return $this->publicCachedJson('naac-score-uploads.index', function () use ($request): array {
            $query = NaacScoreUpload::query()->latest();
            $result = $this->paginateQuery($query, $request);

            if (is_array($result)) {
                return ['data' => $result];
            }

            return [
                'data' => $result->items(),
                'meta' => [
                    'current_page' => $result->currentPage(),
                    'last_page' => $result->lastPage(),
                    'per_page' => $result->perPage(),
                    'total' => $result->total(),
                ],
            ];
        }, $request);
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

        $item = NaacScoreUpload::query()->create([
            'title' => trim($validated['title']),
            'pdf_name' => $storedName,
            'pdf_mime_type' => $mimeType,
            'pdf_size' => $size,
        ]);
        $this->bustPublicApiCache();

        return response()->json([
            'message' => 'NAAC score document uploaded successfully.',
            'data' => $item,
        ], 201);
    }

    public function update(Request $request, NaacScoreUpload $naacScoreUpload): JsonResponse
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
            ProjectUploads::deleteAny($naacScoreUpload->pdf_name);
            $storedName = ProjectUploads::store($pdf);

            $attributes['pdf_name'] = $storedName;
            $attributes['pdf_mime_type'] = $mimeType;
            $attributes['pdf_size'] = $size;
        }

        $naacScoreUpload->update($attributes);
        $this->bustPublicApiCache();

        return response()->json([
            'message' => 'NAAC score document updated successfully.',
            'data' => $naacScoreUpload->fresh(),
        ]);
    }

    public function destroy(NaacScoreUpload $naacScoreUpload): JsonResponse
    {
        ProjectUploads::deleteAny($naacScoreUpload->pdf_name);
        $naacScoreUpload->delete();
        $this->bustPublicApiCache();

        return response()->json([
            'message' => 'NAAC score document removed successfully.',
        ]);
    }

    public function pdf(NaacScoreUpload $naacScoreUpload): Response
    {
        $content = ProjectUploads::read($naacScoreUpload->pdf_name);
        abort_if($content === null, 404);

        $fileName = $this->safeInlineFilename($naacScoreUpload->pdf_name);

        return response($content, 200, [
            'Content-Type' => $naacScoreUpload->pdf_mime_type ?: 'application/pdf',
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
