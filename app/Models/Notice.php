<?php

namespace App\Models;

use App\Support\ProjectUploads;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Notice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'body',
        'type',
        'link_url',
        'link_label',
        'is_active',
        'deactivates_at',
        'pdf_name',
        'pdf_mime_type',
        'pdf_size',
        'pdf_content',
        'added_by',
    ];

    protected $hidden = [
        'pdf_content',
    ];

    protected $appends = [
        'has_pdf',
        'pdf_url',
        'admin_pdf_url',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'deactivates_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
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
