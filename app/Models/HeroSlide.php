<?php

namespace App\Models;

use App\Support\ProjectUploads;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $title
 * @property string|null $subtitle
 * @property string|null $image_name
 * @property string|null $image_mime_type
 * @property int|null $image_size
 * @property string|null $image_content
 * @property string|null $button_text
 * @property string|null $button_link
 * @property int $sort_order
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string|null $image_url
 */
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
        'is_fixed',
    ];

    protected $hidden = [
        'image_content',
    ];

    protected $appends = [
        'image_url',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_fixed' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->id) {
            return null;
        }

        if ($this->is_fixed) {
            return '/api/homepage-banners/'.$this->id.'/image';
        }

        return '/api/hero-slides/'.$this->id.'/image';
    }
}
