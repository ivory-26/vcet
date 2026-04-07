<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $title
 * @property string|null $value
 * @property string|null $participant_name
 * @property string|null $participant_avatar
 * @property string|null $participant_role
 * @property \Illuminate\Support\Carbon|null $date
 * @property string|null $category
 * @property string|null $document_name
 * @property string|null $document_url
 * @property string|null $description
 * @property string|null $icon
 * @property string|null $image_url
 * @property int $sort_order
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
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
        'image_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'date' => 'date',
    ];
}
