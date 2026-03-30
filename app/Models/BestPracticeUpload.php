<?php

namespace App\Models;

use App\Support\ProjectUploads;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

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

