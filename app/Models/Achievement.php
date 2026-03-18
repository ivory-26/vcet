<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'title',
        'value',
        'participant_name',
        'participant_avatar',
        'participant_role',
        'date',
        'category',
        'document_name',
        'document_url',
        'description',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'date' => 'date',
    ];
}
