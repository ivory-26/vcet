<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoticeRequest;
use App\Http\Requests\UpdateNoticeRequest;
use App\Models\Notice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use RuntimeException;

class NoticeController extends Controller
{
    /**
     * Public endpoint — returns active, non-expired notices for the frontend.
     */
    public function index(): JsonResponse
    {
        $notices = Notice::query()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('deactivates_at')
                    ->orWhere('deactivates_at', '>', now());
            })
            ->latest()
            ->get();

        return response()->json($notices);
    }

    /**
     * Admin endpoint — returns all notices (including inactive/deleted) paginated.
     */
    public function all(): JsonResponse
    {
        $notices = Notice::withTrashed()
            ->with('author:id,name,email')
            ->latest()
            ->paginate(25);

        return response()->json($notices);
    }

    /**
     * Store a new notice.
     */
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

        $notice->refresh()->load('author:id,name,email');

        return response()->json([
            'message' => 'Notice created successfully.',
            'notice' => $notice,
        ], 201);
    }

    /**
     * Update notice content / metadata.
     */
    public function update(UpdateNoticeRequest $request, Notice $notice): JsonResponse
    {
        $validated = Arr::except($request->validated(), ['pdf', 'remove_pdf']);

        if ($request->boolean('remove_pdf')) {
            $validated = [
                ...$validated,
                ...$this->emptyPdfAttributes(),
            ];
        }

        if ($request->file('pdf') instanceof UploadedFile) {
            $validated = [
                ...$validated,
                ...$this->buildPdfAttributes($request->file('pdf')),
            ];
        }

        $notice->update($validated);

        return response()->json([
            'message' => 'Notice updated successfully.',
            'notice' => $notice->fresh('author:id,name,email'),
        ]);
    }

    /**
     * Public endpoint — streams the PDF inline for active notices.
     */
    public function pdf(Notice $notice): Response
    {
        abort_unless($notice->is_active, 404);
        abort_if($notice->deactivates_at?->isPast(), 404);

        return $this->streamPdf($notice, false);
    }

    /**
     * Admin endpoint — streams the PDF inline for previewing drafts too.
     */
    public function previewPdf(Notice $notice): Response
    {
        return $this->streamPdf($notice, true);
    }

    /**
     * Activate a notice.
     */
    public function activate(Notice $notice): JsonResponse
    {
        $notice->update(['is_active' => true]);

        return response()->json(['message' => 'Notice activated.', 'notice' => $notice]);
    }

    /**
     * Deactivate a notice.
     */
    public function deactivate(Notice $notice): JsonResponse
    {
        $notice->update(['is_active' => false]);

        return response()->json(['message' => 'Notice deactivated.', 'notice' => $notice]);
    }

    /**
     * Set (or clear) a scheduled deactivation date/time.
     */
    public function setDeactivatesAt(Request $request, Notice $notice): JsonResponse
    {
        $request->validate([
            'deactivates_at' => ['nullable', 'date', 'after:now'],
        ]);

        $notice->update(['deactivates_at' => $request->input('deactivates_at')]);

        return response()->json([
            'message' => 'Deactivation schedule updated.',
            'deactivates_at' => $notice->deactivates_at,
        ]);
    }

    /**
     * Soft-delete a notice.
     */
    public function destroy(Notice $notice): JsonResponse
    {
        $notice->delete();

        return response()->json(['message' => 'Notice deleted.']);
    }

    /**
     * Restore a soft-deleted notice.
     */
    public function restore(int $id): JsonResponse
    {
        $notice = Notice::withTrashed()->findOrFail($id);
        $notice->restore();

        return response()->json(['message' => 'Notice restored.', 'notice' => $notice]);
    }

    /**
     * @return array<string, string|int|null>
     */
    private function buildPdfAttributes(?UploadedFile $file): array
    {
        if (! $file instanceof UploadedFile) {
            return $this->emptyPdfAttributes();
        }

        $compressed = gzencode($file->get(), 9);

        if ($compressed === false) {
            throw new RuntimeException('Unable to compress the uploaded PDF.');
        }

        return [
            'pdf_name' => $file->getClientOriginalName(),
            'pdf_mime_type' => $file->getClientMimeType() ?: 'application/pdf',
            'pdf_size' => $file->getSize(),
            'pdf_content' => base64_encode($compressed),
        ];
    }

    /**
     * @return array<string, null>
     */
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
        abort_unless(filled($notice->pdf_content), 404);

        $decoded = base64_decode($notice->pdf_content, true);
        abort_if($decoded === false, 500, 'Stored PDF could not be decoded.');

        $content = gzdecode($decoded);
        abort_if($content === false, 500, 'Stored PDF could not be decompressed.');

        $fileName = $this->safeInlineFilename($notice->pdf_name ?? "{$notice->title}.pdf");

        return response($content, 200, [
            'Content-Type' => $notice->pdf_mime_type ?: 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$fileName.'"',
            'Content-Length' => (string) strlen($content),
            'Cache-Control' => $isAdminPreview ? 'private, no-store' : 'public, max-age=300',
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
