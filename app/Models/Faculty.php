<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string|null $profile_image
 * @property string|null $slug
 * @property string|null $name
 * @property string|null $department
 * @property string|null $designation
 * @property array|null $basicInfo
 * @property array|null $qualifications
 * @property array|null $experience
 * @property array|null $academic
 * @property array|null $publications
 * @property array|null $rolesAndAwards
 * @property array|null $onlineLinks
 * @property array|null $memberships
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read array|null $profileImage
 */
class Faculty extends Model
{
    use HasFactory;

    protected $table = 'faculty';

    protected $fillable = [
        'profile_image',
        'slug',
        'name',
        'department',
        'designation',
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
        'basicInfo' => 'array',
        'qualifications' => 'array',
        'experience' => 'array',
        'academic' => 'array',
        'publications' => 'array',
        'rolesAndAwards' => 'array',
        'onlineLinks' => 'array',
        'memberships' => 'array',
        'is_active' => 'boolean',
    ];

    protected $appends = ['profileImage']; // Frontend expects profileImage: { url: string }

    protected static function booted()
    {
        static::saving(function ($faculty) {
            if (! empty($faculty->basicInfo) && isset($faculty->basicInfo['fullName'])) {
                $baseSlug = Str::slug($faculty->basicInfo['fullName']);
                $slug = $baseSlug;
                $count = 1;

                while (static::where('slug', $slug)->where('id', '!=', $faculty->id)->exists()) {
                    $slug = $baseSlug.'-'.$count;
                    $count++;
                }

                $faculty->slug = $slug;
            }
        });
    }

    public function getProfileImageAttribute(): ?array
    {
        $path = $this->attributes['profile_image'] ?? null;
        if (! $path) {
            return null;
        }

        $normalized = ltrim(str_replace('\\', '/', (string) $path), '/');
        if (str_starts_with($normalized, 'images/')) {
            return ['url' => url($normalized)];
        }

        return ['url' => url('storage/'.$normalized)];
    }

    public function setNameAttribute($value): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $basicInfo = is_array($this->basicInfo) ? $this->basicInfo : [];
        $basicInfo['fullName'] = (string) $value;
        $this->attributes['basicInfo'] = json_encode($basicInfo);
    }

    public function setDepartmentAttribute($value): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $basicInfo = is_array($this->basicInfo) ? $this->basicInfo : [];
        $basicInfo['department'] = (string) $value;
        $this->attributes['basicInfo'] = json_encode($basicInfo);
    }

    public function setDesignationAttribute($value): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $basicInfo = is_array($this->basicInfo) ? $this->basicInfo : [];
        $basicInfo['designation'] = (string) $value;
        $this->attributes['basicInfo'] = json_encode($basicInfo);
    }
}
