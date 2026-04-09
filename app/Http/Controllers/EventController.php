<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Traits\InteractsWithPublicApiCache;
use App\Models\Event;
use App\Support\ProjectUploads;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class EventController extends Controller
{
    use InteractsWithPublicApiCache;

    public function index(Request $request): JsonResponse
    {
        return $this->publicCachedJson('events.index', function (): array {
            $today = now()->toDateString();
            $currentTime = now()->format('H:i');

            $events = Event::query()
                ->where('is_active', true)
                ->where(function ($q): void {
                    $q->where('status', '!=', 'Cancelled')
                        ->orWhereNull('status');
                })
                ->where(function ($q) use ($today, $currentTime): void {
                    // Either the explicit expiry has not passed
                    $q->where('expiry_date', '>', $today)
                        ->orWhere(function ($q) use ($today, $currentTime): void {
                            $q->where('expiry_date', $today)
                                ->where(function ($q) use ($currentTime): void {
                                    $q->whereNull('expiry_time')
                                        ->orWhere('expiry_time', '>=', $currentTime);
                                });
                        })
                        // OR there is no expiry date, so we only show it if the event date is today or future
                        ->orWhere(function ($q) use ($today): void {
                            $q->whereNull('expiry_date')
                                ->where('date', '>=', $today);
                        });
                })
                ->orderByDesc('is_featured')
                ->orderBy('date', 'asc')
                ->orderBy('id')
                ->get();

            return [
                'success' => true,
                'data' => $events,
            ];
        }, $request);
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
        $this->bustPublicApiCache();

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

        $hasNewImage = $request->hasFile('image');
        $hasNewAttachment = $request->hasFile('attachment');

        if ($request->boolean('remove_image') || $hasNewImage) {
            ProjectUploads::deleteAny($event->image_name);
        }

        if ($request->boolean('remove_attachment') || $hasNewAttachment) {
            ProjectUploads::deleteAny($event->pdf_name);
        }

        if ($request->boolean('remove_image')) {
            $validated = array_merge($validated, $this->emptyImageAttributes());
        }

        if ($request->boolean('remove_attachment')) {
            $validated = array_merge($validated, $this->emptyPdfAttributes());
        }

        if ($hasNewImage) {
            $validated = array_merge(
                array_diff_key($validated, array_flip(['image'])),
                $this->buildImageAttributes($request->file('image'))
            );
        }

        if ($hasNewAttachment) {
            $validated = array_merge(
                array_diff_key($validated, array_flip(['attachment'])),
                $this->buildPdfAttributes($request->file('attachment'))
            );
        }

        $event->update($validated);
        $this->bustPublicApiCache();

        return response()->json([
            'success' => true,
            'data' => $event->fresh(),
            'message' => 'Event updated successfully.',
        ]);
    }

    public function destroy(Event $event): JsonResponse
    {
        ProjectUploads::deleteAny($event->image_name);
        ProjectUploads::deleteAny($event->pdf_name);
        $event->delete();
        $this->bustPublicApiCache();

        return response()->json([
            'success' => true,
            'message' => 'Event deleted.',
        ]);
    }

    public function image(Event $event): Response
    {
        abort_unless($event->is_active, 404);
        abort_unless(filled($event->image_name) || filled($event->image_content), 404);

        return $this->streamImage($event, false);
    }

    public function previewImage(Event $event): Response
    {
        abort_unless(filled($event->image_name) || filled($event->image_content), 404);

        return $this->streamImage($event, true);
    }

    public function attachment(Event $event): Response
    {
        abort_unless($event->is_active, 404);
        abort_unless(filled($event->pdf_name) || filled($event->pdf_content), 404);

        return $this->streamPdf($event, false);
    }

    public function previewAttachment(Event $event): Response
    {
        abort_unless(filled($event->pdf_name) || filled($event->pdf_content), 404);

        return $this->streamPdf($event, true);
    }

    private function buildImageAttributes(UploadedFile $file): array
    {
        $mimeType = $file->getClientMimeType() ?: 'image/jpeg';
        $size = $file->getSize();
        $storedName = ProjectUploads::store($file);

        return [
            'image_name' => $storedName,
            'image_mime_type' => $mimeType,
            'image_size' => $size,
            'image_content' => null,
        ];
    }

    private function emptyImageAttributes(): array
    {
        return [
            'image_name' => null,
            'image_mime_type' => null,
            'image_size' => null,
            'image_content' => null,
        ];
    }

    private function buildPdfAttributes(UploadedFile $file): array
    {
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

    private function streamImage(Event $event, bool $isAdminPreview): Response
    {
        $content = $this->resolveImageContent($event);
        abort_if($content === null, 404);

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
        $content = $this->resolvePdfContent($event);
        abort_if($content === null, 404);

        $fileName = $this->safeInlineFilename($event->pdf_name ?? "{$event->title}.pdf");

        return response($content, 200, [
            'Content-Type' => $event->pdf_mime_type ?: 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$fileName.'"',
            'Content-Length' => (string) strlen($content),
            'Cache-Control' => $isAdminPreview ? 'private, no-store' : 'public, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function resolveImageContent(Event $event): ?string
    {
        $content = ProjectUploads::read($event->image_name);

        if ($content !== null) {
            return $content;
        }

        if (! filled($event->image_content)) {
            return null;
        }

        $decoded = base64_decode($event->image_content, true);
        if ($decoded === false) {
            abort(500, 'Stored image could not be decoded.');
        }

        $content = gzdecode($decoded);
        if ($content === false) {
            abort(500, 'Stored image could not be decompressed.');
        }

        return $content;
    }

    private function resolvePdfContent(Event $event): ?string
    {
        $content = ProjectUploads::read($event->pdf_name);

        if ($content !== null) {
            return $content;
        }

        if (! filled($event->pdf_content)) {
            return null;
        }

        $decoded = base64_decode($event->pdf_content, true);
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
