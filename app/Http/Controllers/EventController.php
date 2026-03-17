<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use RuntimeException;

class EventController extends Controller
{
    public function index(): JsonResponse
    {
        $today = now()->toDateString();
        $currentTime = now()->format('H:i');

        $events = Event::query()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->where('status', '!=', 'Cancelled')
                    ->orWhereNull('status');
            })
            ->where(function ($q) use ($today, $currentTime) {
                $q->whereNull('expiry_date')
                    ->orWhere('expiry_date', '>', $today)
                    ->orWhere(function ($q) use ($today, $currentTime) {
                        $q->where('expiry_date', $today)
                            ->where(function ($q) use ($currentTime) {
                                $q->whereNull('expiry_time')
                                    ->orWhere('expiry_time', '>=', $currentTime);
                            });
                    });
            })
            ->orderByDesc('is_featured')
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $events,
        ]);
    }

    public function all(): JsonResponse
    {
        $events = Event::query()
            ->orderBy('date', 'desc')
            ->paginate(25);

        return response()->json($events);
    }

    public function store(StoreEventRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated = array_merge(
                array_diff_key($validated, array_flip(['image'])),
                $this->buildImageAttributes($request->file('image'))
            );
        }

        if ($request->hasFile('attachment')) {
            $validated = array_merge(
                array_diff_key($validated, array_flip(['attachment'])),
                $this->buildPdfAttributes($request->file('attachment'))
            );
        }

        $event = Event::create($validated);

        return response()->json([
            'success' => true,
            'data' => $event,
            'message' => 'Event created successfully.',
        ], 201);
    }

    public function show(Event $event): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $event,
        ]);
    }

    public function update(Request $request, Event $event): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'date' => 'sometimes|date',
            'time' => 'nullable|string|max:255',
            'venue' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'status' => 'nullable|in:Upcoming,Completed,Cancelled',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'expiry_date' => 'nullable|date',
            'expiry_time' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'attachment' => 'nullable|file|mimes:pdf|max:10240',
            'external_link' => 'nullable|url|max:2048',
            'remove_image' => 'boolean',
            'remove_attachment' => 'boolean',
        ]);

        if ($request->boolean('remove_image')) {
            $validated = array_merge($validated, $this->emptyImageAttributes());
        }

        if ($request->boolean('remove_attachment')) {
            $validated = array_merge($validated, $this->emptyPdfAttributes());
        }

        if ($request->hasFile('image')) {
            $validated = array_merge(
                array_diff_key($validated, array_flip(['image'])),
                $this->buildImageAttributes($request->file('image'))
            );
        }

        if ($request->hasFile('attachment')) {
            $validated = array_merge(
                array_diff_key($validated, array_flip(['attachment'])),
                $this->buildPdfAttributes($request->file('attachment'))
            );
        }

        $event->update($validated);

        return response()->json([
            'success' => true,
            'data' => $event->fresh(),
            'message' => 'Event updated successfully.',
        ]);
    }

    public function destroy(Event $event): JsonResponse
    {
        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event deleted.',
        ]);
    }

    /**
     * Public endpoint — streams the event image inline.
     */
    public function image(Event $event): Response
    {
        abort_unless($event->is_active, 404);
        abort_unless(filled($event->image_content), 404);

        return $this->streamImage($event, false);
    }

    /**
     * Admin endpoint — streams the event image inline (including inactive).
     */
    public function previewImage(Event $event): Response
    {
        abort_unless(filled($event->image_content), 404);

        return $this->streamImage($event, true);
    }

    /**
     * Public endpoint — streams the event PDF attachment inline (opens in new tab).
     */
    public function attachment(Event $event): Response
    {
        abort_unless($event->is_active, 404);
        abort_unless(filled($event->pdf_content), 404);

        return $this->streamPdf($event, false);
    }

    /**
     * Admin endpoint — streams the PDF for previewing drafts too.
     */
    public function previewAttachment(Event $event): Response
    {
        abort_unless(filled($event->pdf_content), 404);

        return $this->streamPdf($event, true);
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    /** @return array<string, mixed> */
    private function buildImageAttributes(UploadedFile $file): array
    {
        $compressed = gzencode($file->get(), 6);

        if ($compressed === false) {
            throw new RuntimeException('Unable to compress the uploaded image.');
        }

        return [
            'image_name' => $file->getClientOriginalName(),
            'image_mime_type' => $file->getClientMimeType() ?: 'image/jpeg',
            'image_size' => $file->getSize(),
            'image_content' => base64_encode($compressed),
        ];
    }

    /** @return array<string, null> */
    private function emptyImageAttributes(): array
    {
        return [
            'image_name' => null,
            'image_mime_type' => null,
            'image_size' => null,
            'image_content' => null,
        ];
    }

    /** @return array<string, mixed> */
    private function buildPdfAttributes(UploadedFile $file): array
    {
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

    /** @return array<string, null> */
    private function emptyPdfAttributes(): array
    {
        return [
            'pdf_name' => null,
            'pdf_mime_type' => null,
            'pdf_size' => null,
            'pdf_content' => null,
        ];
    }

    private function streamImage(Event $event, bool $isAdminPreview): Response
    {
        $decoded = base64_decode($event->image_content, true);
        abort_if($decoded === false, 500, 'Stored image could not be decoded.');

        $content = gzdecode($decoded);
        abort_if($content === false, 500, 'Stored image could not be decompressed.');

        $fileName = $event->image_name ?? "{$event->title}.jpg";

        return response($content, 200, [
            'Content-Type' => $event->image_mime_type ?: 'image/jpeg',
            'Content-Disposition' => 'inline; filename="'.addslashes($fileName).'"',
            'Content-Length' => (string) strlen($content),
            'Cache-Control' => $isAdminPreview ? 'private, no-store' : 'public, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function streamPdf(Event $event, bool $isAdminPreview): Response
    {
        $decoded = base64_decode($event->pdf_content, true);
        abort_if($decoded === false, 500, 'Stored PDF could not be decoded.');

        $content = gzdecode($decoded);
        abort_if($content === false, 500, 'Stored PDF could not be decompressed.');

        $fileName = $this->safeInlineFilename($event->pdf_name ?? "{$event->title}.pdf");

        return response($content, 200, [
            'Content-Type' => $event->pdf_mime_type ?: 'application/pdf',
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
