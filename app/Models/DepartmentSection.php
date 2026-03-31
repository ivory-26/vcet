<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepartmentSection extends Model
{
    protected $guarded = [];
    protected $casts = [
        'content' => 'array',
        'is_active' => 'boolean',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(DepartmentItem::class)->orderBy('sort_order');
    }
}
