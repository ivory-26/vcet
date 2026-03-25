<?php

namespace App\Models;

use App\Support\ProjectUploads;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'image_name',
        'image_mime_type',
        'image_size',
        'image_content',
        'button_text',
        'button_link',
        'sort_order',
        'is_active',
    ];

    protected $hidden = [
        'image_content',
    ];

    protected $appends = [
        'image_url',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => ProjectUploads::url($this->ensureImageFile())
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

        if (! filled($this->image_content)) {
            return $this->image_name;
        }

        return ProjectUploads::put($this->image_name, $this->image_content);
    }
}
