<?php

namespace App\Models;

use App\Support\ProjectUploads;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'role',
        'text',
        'rating',
        'photo_name',
        'photo_mime_type',
        'photo_size',
        'photo_content',
        'is_active',
    ];

    protected $hidden = [
        'photo_content',
    ];

    protected $appends = [
        'photo',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'rating' => 'integer',
        'photo_size' => 'integer',
    ];

    public function getPhotoAttribute(): ?string
    {
        return ProjectUploads::url($this->ensurePhotoFile());
    }

    private function ensurePhotoFile(): ?string
    {
        if (! filled($this->photo_name)) {
            return null;
        }

        if (ProjectUploads::exists($this->photo_name)) {
            return $this->photo_name;
        }

        if (! filled($this->photo_content)) {
            return $this->photo_name;
        }

        return ProjectUploads::put($this->photo_name, $this->photo_content);
    }
}
