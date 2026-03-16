<?php

namespace App\Models;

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
        'image',
        'category',
        'status',
        'is_featured',
        'is_active',
        'expiry_date',
        'expiry_time',
        'attachment',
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

    public function getAttachmentAttribute($value)
    {
        if ($value) {
            return url($value);
        }
        return null;
    }
}
