<?php

namespace App\Models;

use App\Support\ProjectUploads;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdmissionItem extends Model
{
    /** @use HasFactory<\Database\Factories\AdmissionItemFactory> */
    use HasFactory;

    protected $fillable = [
        'admission_section_id',
        'item_type',
        'title',
        'subtitle',
        'description',
        'category',
        'academic_year',
        'badge',
        'tag',
        'group_key',
        'group_label',
        'intake',
        'metadata',
        'external_url',
        'image_name',
        'image_mime_type',
        'image_size',
        'image_content',
        'pdf_name',
        'pdf_mime_type',
        'pdf_size',
        'pdf_content',
        'is_active',
        'sort_order',
    ];

    protected $hidden = [
        'image_content',
        'pdf_content',
    ];

    protected $appends = [
        'has_image',
        'image_url',
        'admin_image_url',
        'has_pdf',
        'pdf_url',
        'admin_pdf_url',
        'has_document',
        'document_url',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'intake' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(AdmissionSection::class, 'admission_section_id');
    }

    protected function hasImage(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => filled($this->image_name) || filled($this->image_content),
        );
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => ProjectUploads::url($this->ensureImageFile()),
        );
    }

    protected function adminImageUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => ProjectUploads::url($this->ensureImageFile()),
        );
    }

    protected function hasPdf(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => filled($this->pdf_name) || filled($this->pdf_content),
        );
    }

    protected function pdfUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => ProjectUploads::url($this->ensurePdfFile()),
        );
    }

    protected function adminPdfUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => ProjectUploads::url($this->ensurePdfFile()),
        );
    }

    protected function hasDocument(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => $this->has_pdf || filled($this->external_url),
        );
    }

    protected function documentUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->pdf_url ?? $this->external_url,
        );
    }

    private function ensureImageFile(): ?string
    {
        if (! filled($this->image_name)) {
            return null;
        }

        if (ProjectUploads::exists($this->image_name)) {
            return $this->image_name;
        }

        $content = $this->decodeLegacyImage();

        if ($content === null) {
            return $this->image_name;
        }

        return ProjectUploads::put($this->image_name, $content);
    }

    private function ensurePdfFile(): ?string
    {
        if (! filled($this->pdf_name)) {
            return null;
        }

        if (ProjectUploads::exists($this->pdf_name)) {
            return $this->pdf_name;
        }

        $content = $this->decodeLegacyPdf();

        if ($content === null) {
            return $this->pdf_name;
        }

        return ProjectUploads::put($this->pdf_name, $content);
    }

    private function decodeLegacyImage(): ?string
    {
        if (! filled($this->image_content)) {
            return null;
        }

        $decoded = base64_decode($this->image_content, true);

        if ($decoded === false) {
            return null;
        }

        $content = gzdecode($decoded);

        return $content === false ? null : $content;
    }

    private function decodeLegacyPdf(): ?string
    {
        if (! filled($this->pdf_content)) {
            return null;
        }

        $decoded = base64_decode($this->pdf_content, true);

        if ($decoded === false) {
            return null;
        }

        $content = gzdecode($decoded);

        return $content === false ? null : $content;
    }
}
