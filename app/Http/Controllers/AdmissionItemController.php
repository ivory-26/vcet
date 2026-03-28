<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdmissionItemRequest;
use App\Http\Requests\UpdateAdmissionItemRequest;
use App\Models\AdmissionItem;
use App\Models\AdmissionSection;
use App\Support\ProjectUploads;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class AdmissionItemController extends Controller
{
    public function store(StoreAdmissionItemRequest $request, AdmissionSection $admissionSection): JsonResponse
    {
        $validated = Arr::except($request->validated(), ['image', 'pdf', 'remove_image', 'remove_pdf']);

        if ($request->file('image') instanceof UploadedFile) {
            $validated = [
                ...$validated,
                ...$this->buildImageAttributes($request->file('image')),
            ];
        }

        if ($request->file('pdf') instanceof UploadedFile) {
            $validated = [
                ...$validated,
                ...$this->buildPdfAttributes($request->file('pdf')),
            ];
        }

        $item = $admissionSection->items()->create($validated);

        return response()->json([
            'message' => 'Admission item created successfully.',
            'item' => $item->fresh('section'),
        ], 201);
    }

    public function show(AdmissionItem $admissionItem): JsonResponse
    {
        return response()->json($admissionItem->load('section'));
    }

    public function update(UpdateAdmissionItemRequest $request, AdmissionItem $admissionItem): JsonResponse
    {
        $validated = Arr::except($request->validated(), ['image', 'pdf', 'remove_image', 'remove_pdf']);
        $hasNewImage = $request->file('image') instanceof UploadedFile;
        $hasNewPdf = $request->file('pdf') instanceof UploadedFile;

        if ($request->boolean('remove_image') || $hasNewImage) {
            ProjectUploads::deleteAny($admissionItem->image_name);
        }

        if ($request->boolean('remove_pdf') || $hasNewPdf) {
            ProjectUploads::deleteAny($admissionItem->pdf_name);
        }

        if ($request->boolean('remove_image')) {
            $validated = [...$validated, ...$this->emptyImageAttributes()];
        }

        if ($request->boolean('remove_pdf')) {
            $validated = [...$validated, ...$this->emptyPdfAttributes()];
        }

        if ($hasNewImage) {
            $validated = [...$validated, ...$this->buildImageAttributes($request->file('image'))];
        }

        if ($hasNewPdf) {
            $validated = [...$validated, ...$this->buildPdfAttributes($request->file('pdf'))];
        }

        $admissionItem->update($validated);

        return response()->json([
            'message' => 'Admission item updated successfully.',
            'item' => $admissionItem->fresh('section'),
        ]);
    }

    public function destroy(AdmissionItem $admissionItem): JsonResponse
    {
        ProjectUploads::deleteAny($admissionItem->image_name);
        ProjectUploads::deleteAny($admissionItem->pdf_name);
        $admissionItem->delete();

        return response()->json([
            'message' => 'Admission item deleted.',
        ]);
    }

    public function pdf(AdmissionItem $admissionItem): Response
    {
        abort_unless($this->canStreamPublicly($admissionItem), 404);
        abort_unless(filled($admissionItem->pdf_name) || filled($admissionItem->pdf_content), 404);

        return $this->streamPdf($admissionItem, false);
    }

    public function previewPdf(AdmissionItem $admissionItem): Response
    {
        abort_unless(filled($admissionItem->pdf_name) || filled($admissionItem->pdf_content), 404);

        return $this->streamPdf($admissionItem, true);
    }

    public function image(AdmissionItem $admissionItem): Response
    {
        abort_unless($this->canStreamPublicly($admissionItem), 404);
        abort_unless(filled($admissionItem->image_name) || filled($admissionItem->image_content), 404);

        return $this->streamImage($admissionItem, false);
    }

    public function previewImage(AdmissionItem $admissionItem): Response
    {
        abort_unless(filled($admissionItem->image_name) || filled($admissionItem->image_content), 404);

        return $this->streamImage($admissionItem, true);
    }

    private function canStreamPublicly(AdmissionItem $admissionItem): bool
    {
        $admissionItem->loadMissing('section');

        return $admissionItem->is_active && (bool) $admissionItem->section?->is_active;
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

    private function streamImage(AdmissionItem $admissionItem, bool $isAdminPreview): Response
    {
        $content = $this->resolveImageContent($admissionItem);
        abort_if($content === null, 404);

        $fileName = $admissionItem->image_name ?? "{$admissionItem->title}.jpg";

        return response($content, 200, [
            'Content-Type' => $admissionItem->image_mime_type ?: 'image/jpeg',
            'Content-Disposition' => 'inline; filename="'.addslashes($fileName).'"',
            'Content-Length' => (string) strlen($content),
            'Cache-Control' => $isAdminPreview ? 'private, no-store' : 'public, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function streamPdf(AdmissionItem $admissionItem, bool $isAdminPreview): Response
    {
        $content = $this->resolvePdfContent($admissionItem);
        abort_if($content === null, 404);

        $fileName = $this->safeInlineFilename($admissionItem->pdf_name ?? "{$admissionItem->title}.pdf");

        return response($content, 200, [
            'Content-Type' => $admissionItem->pdf_mime_type ?: 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$fileName.'"',
            'Content-Length' => (string) strlen($content),
            'Cache-Control' => $isAdminPreview ? 'private, no-store' : 'public, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function resolveImageContent(AdmissionItem $admissionItem): ?string
    {
        $content = ProjectUploads::read($admissionItem->image_name);

        if ($content !== null) {
            return $content;
        }

        if (! filled($admissionItem->image_content)) {
            return null;
        }

        $decoded = base64_decode($admissionItem->image_content, true);

        if ($decoded === false) {
            abort(500, 'Stored image could not be decoded.');
        }

        $content = gzdecode($decoded);

        if ($content === false) {
            abort(500, 'Stored image could not be decompressed.');
        }

        if ($admissionItem->image_name) {
            ProjectUploads::put($admissionItem->image_name, $content);
        }

        return $content;
    }

    private function resolvePdfContent(AdmissionItem $admissionItem): ?string
    {
        $content = ProjectUploads::read($admissionItem->pdf_name);

        if ($content !== null) {
            return $content;
        }

        if (! filled($admissionItem->pdf_content)) {
            return null;
        }

        $decoded = base64_decode($admissionItem->pdf_content, true);

        if ($decoded === false) {
            abort(500, 'Stored PDF could not be decoded.');
        }

        $content = gzdecode($decoded);

        if ($content === false) {
            abort(500, 'Stored PDF could not be decompressed.');
        }

        if ($admissionItem->pdf_name) {
            ProjectUploads::put($admissionItem->pdf_name, $content);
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
