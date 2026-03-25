<?php

namespace App\Models;

use App\Support\ProjectUploads;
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
