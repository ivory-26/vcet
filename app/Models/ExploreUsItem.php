<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExploreUsItem extends Model
{
    protected $fillable = [
        'identifier',
        'title',
        'icon',
        'url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
