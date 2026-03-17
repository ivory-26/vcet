<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'organizer',
        'description',
        'date',
        'time',
        'venue',
        'category',
        'status',
        'is_featured',
        'is_active',
        'expiry_date',
        'expiry_time',
        'image_name',
        'image_mime_type',
        'image_size',
        'image_content',
        'pdf_name',
        'pdf_mime_type',
        'pdf_size',
        'pdf_content',
        'external_link',
    ];

    protected $hidden = [
        'image_content',
        'pdf_content',
    ];

    protected $appends = [
        'has_image',
        'image',
        'image_url',
        'admin_image_url',
        'has_pdf',
        'attachment',
        'pdf_url',
        'admin_pdf_url',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date:Y-m-d',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'expiry_date' => 'date:Y-m-d',
        ];
    }

    protected function hasImage(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => filled($this->image_content),
        );
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->has_image
                ? (auth()->check() ? "/api/events/{$this->id}/image-preview" : "/api/events/{$this->id}/image")
                : null,
        );
    }

    protected function adminImageUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->has_image ? "/api/events/{$this->id}/image-preview" : null,
        );
    }

    protected function hasPdf(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => filled($this->pdf_content),
        );
    }

    protected function pdfUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->has_pdf
                ? (auth()->check() ? "/api/events/{$this->id}/attachment-preview" : "/api/events/{$this->id}/attachment")
                : null,
        );
    }

    protected function adminPdfUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->has_pdf ? "/api/events/{$this->id}/attachment-preview" : null,
        );
    }

    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->image_url,
        );
    }

    protected function attachment(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->pdf_url,
        );
    }
}
