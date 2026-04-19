<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the initial placement year stats that were previously hardcoded
 * in the frontend Placements component.
 */
return new class extends Migration
{
    public function up(): void
    {
        $rows = [
            ['year' => '2017-18', 'count' => 299, 'is_covid' => false, 'is_ongoing' => false, 'sort_order' => 1],
            ['year' => '2018-19', 'count' => 320, 'is_covid' => false, 'is_ongoing' => false, 'sort_order' => 2],
            ['year' => '2019-20', 'count' => 263, 'is_covid' => true,  'is_ongoing' => false, 'sort_order' => 3],
            ['year' => '2020-21', 'count' => 305, 'is_covid' => true,  'is_ongoing' => false, 'sort_order' => 4],
            ['year' => '2021-22', 'count' => 257, 'is_covid' => true,  'is_ongoing' => false, 'sort_order' => 5],
            ['year' => '2022-23', 'count' => 261, 'is_covid' => false, 'is_ongoing' => false, 'sort_order' => 6],
            ['year' => '2023-24', 'count' => 228, 'is_covid' => false, 'is_ongoing' => false, 'sort_order' => 7],
            ['year' => '2024-25', 'count' => 241, 'is_covid' => false, 'is_ongoing' => false, 'sort_order' => 8],
            ['year' => '2025-26', 'count' => 190, 'is_covid' => false, 'is_ongoing' => true,  'sort_order' => 9],
        ];

        $now = now();
        foreach ($rows as &$row) {
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
        }

        DB::table('placement_year_stats')->insert($rows);
    }

    public function down(): void
    {
        // Only remove the originally seeded rows — do NOT truncate, which would
        // destroy any data the admin has added since this migration ran.
        $seededYears = [
            '2017-18', '2018-19', '2019-20', '2020-21', '2021-22',
            '2022-23', '2023-24', '2024-25', '2025-26',
        ];

        DB::table('placement_year_stats')->whereIn('year', $seededYears)->delete();
    }
};
