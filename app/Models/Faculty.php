<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Faculty extends Model
{
    use HasFactory;

    protected $table = 'faculty';

    protected $fillable = [
        'profile_image',
        'slug',
        'basicInfo',
        'qualifications',
        'experience',
        'academic',
        'publications',
        'rolesAndAwards',
        'onlineLinks',
        'memberships',
        'is_active',
    ];

    protected $casts = [
        'basicInfo'      => 'array',
        'qualifications' => 'array',
        'experience'     => 'array',
        'academic'       => 'array',
        'publications'   => 'array',
        'rolesAndAwards' => 'array',
        'onlineLinks'    => 'array',
        'memberships'    => 'array',
        'is_active'      => 'boolean',
    ];

    protected $appends = ['profileImage']; // Frontend expects profileImage: { url: string }

    protected static function booted()
    {
        static::saving(function ($faculty) {
            if (!empty($faculty->basicInfo) && isset($faculty->basicInfo['fullName'])) {
                $baseSlug = Str::slug($faculty->basicInfo['fullName']);
                $slug = $baseSlug;
                $count = 1;

                while (static::where('slug', $slug)->where('id', '!=', $faculty->id)->exists()) {
                    $slug = $baseSlug . '-' . $count;
                    $count++;
                }

                $faculty->slug = $slug;
            }
        });
    }

    public function getProfileImageAttribute(): ?array
    {
        $path = $this->attributes['profile_image'] ?? null;
        return $path 
            ? ['url' => url('storage/' . $path)]
            : null;
    }
}
