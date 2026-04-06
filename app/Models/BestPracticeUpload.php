<?php

namespace App\Models;

use App\Support\ProjectUploads;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $title
 * @property string|null $pdf_name
 * @property string|null $pdf_mime_type
 * @property int|null $pdf_size
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string|null $pdf_url
 */
class BestPracticeUpload extends Model
{
    protected $fillable = [
        'title',
        'pdf_name',
        'pdf_mime_type',
        'pdf_size',
    ];

    protected $appends = [
        'pdf_url',
    ];

    protected function pdfUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => ProjectUploads::url($this->pdf_name),
        );
    }
}
