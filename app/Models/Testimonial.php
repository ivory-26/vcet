<?php

namespace App\Models;

use App\Support\ProjectUploads;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $name
 * @property string|null $role
 * @property string|null $text
 * @property int|null $rating
 * @property string|null $photo_name
 * @property string|null $photo_mime_type
 * @property int|null $photo_size
 * @property string|null $photo_content
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string|null $photo
 */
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
        return ProjectUploads::url($this->photo_name);
    }
}
