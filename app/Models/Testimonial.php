<?php

namespace App\Models;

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
        'photo', // to match frontend type
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'rating' => 'integer',
        'photo_size' => 'integer',
    ];

    public function getPhotoAttribute()
    {
        return $this->photo_name 
            ? url('/api/testimonials/' . $this->id . '/image') 
            : null;
    }
}
