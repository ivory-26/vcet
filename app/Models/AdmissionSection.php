<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdmissionSection extends Model
{
    /** @use HasFactory<\Database\Factories\AdmissionSectionFactory> */
    use HasFactory;

    protected $fillable = [
        'slug',
        'navigation_title',
        'title',
        'summary',
        'description',
        'section_type',
        'has_dropdown',
        'dropdown_key',
        'content',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'has_dropdown' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function items(): HasMany
    {
        return $this->hasMany(AdmissionItem::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
