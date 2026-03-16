<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlacementYearStat extends Model
{
    use HasFactory;
    protected $fillable = [
        'year',
        'count',
        'is_covid',
        'is_ongoing',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'count'      => 'integer',
            'is_covid'   => 'boolean',
            'is_ongoing' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
