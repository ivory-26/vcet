<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $year
 * @property int $count
 * @property bool $is_covid
 * @property bool $is_ongoing
 * @property int $sort_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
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
            'count' => 'integer',
            'is_covid' => 'boolean',
            'is_ongoing' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
