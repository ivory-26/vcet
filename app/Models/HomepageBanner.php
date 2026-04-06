<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;

class HomepageBanner extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image_name',
        'image_mime_type',
        'image_size',
        'sort_order',
        'is_active',
        'is_fixed',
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

        return URL::to('/api/homepage-banners/'.$this->id.'/image');
    }
}
