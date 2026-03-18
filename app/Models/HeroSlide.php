<?php

namespace App\Models;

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
        'image_content', // Hide content by default so list requests aren't massive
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
            get: fn () => $this->id ? url("/api/hero-slides/{$this->id}/image") : null
        );
    }
}
