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
            get: fn (): ?string => ProjectUploads::url($this->image_name),
        );
    }

    protected function adminImageUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->image_url ?? $this->external_url,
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
            get: function (): ?string {
                if (filled($this->pdf_content)) {
                    return url("/api/admission-items/{$this->id}/pdf");
                }

                return ProjectUploads::url($this->pdf_name);
            },
        );
    }

    protected function adminPdfUrl(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                if (filled($this->pdf_content)) {
                    return url("/api/admission-items/{$this->id}/pdf-preview");
                }

                return $this->pdf_url ?? $this->external_url;
            },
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
}
