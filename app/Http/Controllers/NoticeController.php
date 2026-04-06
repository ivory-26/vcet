<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoticeRequest;
use App\Http\Traits\InteractsWithPublicApiCache;
use App\Http\Requests\UpdateNoticeRequest;
use App\Models\Notice;
use App\Support\ProjectUploads;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class NoticeController extends Controller
{
    use InteractsWithPublicApiCache;

    public function index(Request $request): JsonResponse
    {
        return $this->publicCachedJson('notices.index', function (): array {
            return Notice::query()
                ->where('is_active', true)
                ->where(function ($q): void {
                    $q->whereNull('deactivates_at')
                        ->orWhere('deactivates_at', '>', now());
                })
                ->latest()
                ->get()
                ->all();
        }, $request);
    }

    public function all(): JsonResponse
    {
        $notices = Notice::withTrashed()
            ->with('author:id,name,email')
            ->latest()
            ->paginate(25);

        return response()->json($notices);
    }

    public function store(StoreNoticeRequest $request): JsonResponse
    {
        $userId = (int) $request->user()->getAuthIdentifier();
        $validated = $request->validated();

        $notice = Notice::create([
            ...Arr::except($validated, ['pdf', 'remove_pdf']),
            'type' => $request->input('type', 'general'),
            ...$this->buildPdfAttributes($request->file('pdf')),
            'added_by' => $userId,
        ]);
        $this->bustPublicApiCache();

        $notice->refresh()->load('author:id,name,email');

        return response()->json([
            'message' => 'Notice created successfully.',
            'notice' => $notice,
        ], 201);
    }

    public function update(UpdateNoticeRequest $request, Notice $notice): JsonResponse
    {
        $validated = Arr::except($request->validated(), ['pdf', 'remove_pdf']);
        $hasNewPdf = $request->file('pdf') instanceof UploadedFile;

        if ($request->boolean('remove_pdf') || $hasNewPdf) {
            ProjectUploads::deleteAny($notice->pdf_name);
        }

        if ($request->boolean('remove_pdf')) {
            $validated = [...$validated, ...$this->emptyPdfAttributes()];
        }

        if ($hasNewPdf) {
            $validated = [...$validated, ...$this->buildPdfAttributes($request->file('pdf'))];
        }

        $notice->update($validated);
        $this->bustPublicApiCache();

        return response()->json([
            'message' => 'Notice updated successfully.',
            'notice' => $notice->fresh('author:id,name,email'),
        ]);
    }

    public function pdf(Notice $notice): Response
    {
        abort_unless($notice->is_active, 404);
        abort_if($notice->deactivates_at?->isPast(), 404);

        return $this->streamPdf($notice, false);
    }

    public function previewPdf(Notice $notice): Response
    {
        return $this->streamPdf($notice, true);
    }

    public function activate(Notice $notice): JsonResponse
    {
        $notice->update(['is_active' => true]);
        $this->bustPublicApiCache();

        return response()->json(['message' => 'Notice activated.', 'notice' => $notice]);
    }

    public function deactivate(Notice $notice): JsonResponse
    {
        $notice->update(['is_active' => false]);
        $this->bustPublicApiCache();

        return response()->json(['message' => 'Notice deactivated.', 'notice' => $notice]);
    }

    public function setDeactivatesAt(Request $request, Notice $notice): JsonResponse
    {
        $request->validate([
            'deactivates_at' => ['nullable', 'date', 'after:now'],
        ]);

        $notice->update(['deactivates_at' => $request->input('deactivates_at')]);
        $this->bustPublicApiCache();

        return response()->json([
            'message' => 'Deactivation schedule updated.',
            'deactivates_at' => $notice->deactivates_at,
        ]);
    }

    public function destroy(Notice $notice): JsonResponse
    {
        ProjectUploads::deleteAny($notice->pdf_name);
        $notice->delete();
        $this->bustPublicApiCache();

        return response()->json(['message' => 'Notice deleted.']);
    }

    public function restore(int $id): JsonResponse
    {
        $notice = Notice::withTrashed()->findOrFail($id);
        $notice->restore();
        $this->bustPublicApiCache();

        return response()->json(['message' => 'Notice restored.', 'notice' => $notice]);
    }

    private function buildPdfAttributes(?UploadedFile $file): array
    {
        if (! $file instanceof UploadedFile) {
            return $this->emptyPdfAttributes();
        }

        $mimeType = $file->getClientMimeType() ?: 'application/pdf';
        $size = $file->getSize();
        $storedName = ProjectUploads::store($file);

        return [
            'pdf_name' => $storedName,
            'pdf_mime_type' => $mimeType,
            'pdf_size' => $size,
            'pdf_content' => null,
        ];
    }

    private function emptyPdfAttributes(): array
    {
        return [
            'pdf_name' => null,
            'pdf_mime_type' => null,
            'pdf_size' => null,
            'pdf_content' => null,
        ];
    }

    private function streamPdf(Notice $notice, bool $isAdminPreview): Response
    {
        $content = $this->resolvePdfContent($notice);
        abort_if($content === null, 404);

        $fileName = $this->safeInlineFilename($notice->pdf_name ?? "{$notice->title}.pdf");

        return response($content, 200, [
            'Content-Type' => $notice->pdf_mime_type ?: 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$fileName.'"',
            'Content-Length' => (string) strlen($content),
            'Cache-Control' => $isAdminPreview ? 'private, no-store' : 'public, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function resolvePdfContent(Notice $notice): ?string
    {
        $content = ProjectUploads::read($notice->pdf_name);

        if ($content !== null) {
            return $content;
        }

        if (! filled($notice->pdf_content)) {
            return null;
        }

        $decoded = base64_decode($notice->pdf_content, true);
        if ($decoded === false) {
            abort(500, 'Stored PDF could not be decoded.');
        }

        $content = gzdecode($decoded);
        if ($content === false) {
            abort(500, 'Stored PDF could not be decompressed.');
        }

        return $content;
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
