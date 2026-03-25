<?php

namespace App\Models;

use App\Support\ProjectUploads;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Placement extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'package_lpa' => 'float',
            'student_count' => 'integer',
            'year' => 'integer',
        ];
    }

    protected function logo(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => ProjectUploads::url(ProjectUploads::migrateLegacyPath($value)),
        );
    }
}
