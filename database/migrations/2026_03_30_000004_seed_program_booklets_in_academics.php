<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $defaultBooklets = [
            [
                'title' => 'Booklet Part 1',
                'description' => '',
                'year' => '2022-23',
                'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2022/08/Honours-Minor-Degree-Program-_Booklet_Part-1-Final.pdf',
                'fileName' => null,
            ],
            [
                'title' => 'Booklet Part 2',
                'description' => '',
                'year' => '2022-23',
                'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2022/08/Honours-Minor-Degree-Program-Booklet-_Part-2_Detailed-Syllabus-Final.pdf',
                'fileName' => null,
            ],
        ];
        $defaultCalendars = [
            [
                'title' => 'EVEN SEM 2025-26 SE TE BE (Tentative)',
                'description' => 'TENTATIVE',
                'year' => '2025-26',
                'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2026/01/Academic_Calendar_Even_2025-26.pdf',
                'fileName' => null,
            ],
            [
                'title' => 'ODD SEM 2025-26 SE TE BE',
                'description' => '',
                'year' => '2025-26',
                'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2025/08/acad-calen-odd-25-26.pdf',
                'fileName' => null,
            ],
            [
                'title' => 'EVEN SEM 2024-25',
                'description' => '',
                'year' => '2024-25',
                'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2024/12/Academic_Calender_2024_25_Even_2025-1.pdf',
                'fileName' => null,
            ],
            [
                'title' => 'ODD SEM 2024-25 FE ME',
                'description' => '',
                'year' => '2024-25',
                'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2024/09/Adobe-Scan-13-Sep-2024.pdf',
                'fileName' => null,
            ],
            [
                'title' => 'ODD SEM 2024-25 SE TE BE',
                'description' => '',
                'year' => '2024-25',
                'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2024/07/Adobe-Scan-05-Jul-2024-3.pdf',
                'fileName' => null,
            ],
            [
                'title' => 'EVEN SEM 2023-24 SE TE BE',
                'description' => '',
                'year' => '2023-24',
                'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2024/06/Academic-Calendar_Even-Sem_-2023-2024.pdf',
                'fileName' => null,
            ],
            [
                'title' => 'EVEN SEM 2022-23 SE TE BE',
                'description' => '',
                'year' => '2022-23',
                'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2023/01/Academic-Calendar-Even-Semester-2022-23-SE-TE-BE.pdf',
                'fileName' => null,
            ],
            [
                'title' => 'FE & ME EVEN SEM 2022-23',
                'description' => '',
                'year' => '2022-23',
                'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2023/03/FE_SemII_Academic_Calendar2022-23.pdf',
                'fileName' => null,
            ],
            [
                'title' => 'FE ODD SEM 2022-23',
                'description' => '',
                'year' => '2022-23',
                'fileUrl' => 'https://vcet.edu.in/wp-content/uploads/2023/01/Academic-Calendar-Odd-Semester-2022-23-F.E.pdf',
                'fileName' => null,
            ],
        ];

        $record = DB::table('academics')->orderBy('id')->first();

        if (! $record) {
            DB::table('academics')->insert([
                'program_booklets' => json_encode($defaultBooklets, JSON_UNESCAPED_SLASHES),
                'academic_calendars' => json_encode($defaultCalendars, JSON_UNESCAPED_SLASHES),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return;
        }

        $existingBooklets = json_decode((string) ($record->program_booklets ?? '[]'), true);
        $existingCalendars = json_decode((string) ($record->academic_calendars ?? '[]'), true);
        $existingBooklets = is_array($existingBooklets) ? $existingBooklets : [];
        $existingCalendars = is_array($existingCalendars) ? $existingCalendars : [];

        $mergedBooklets = $this->mergeDefaults($defaultBooklets, $existingBooklets);
        $mergedCalendars = $this->mergeDefaults($defaultCalendars, $existingCalendars);

        if ($mergedBooklets !== $existingBooklets || $mergedCalendars !== $existingCalendars) {
            DB::table('academics')
                ->where('id', $record->id)
                ->update([
                    'program_booklets' => json_encode($mergedBooklets, JSON_UNESCAPED_SLASHES),
                    'academic_calendars' => json_encode($mergedCalendars, JSON_UNESCAPED_SLASHES),
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Intentionally no-op to avoid destructive data loss on existing academics content.
    }

    private function mergeDefaults(array $defaults, array $existing): array
    {
        $remaining = $existing;
        $merged = [];

        foreach ($defaults as $default) {
            $existingIndex = collect($remaining)->search(function ($item) use ($default): bool {
                return ($item['title'] ?? null) === ($default['title'] ?? null)
                    || (($item['fileUrl'] ?? null) && ($item['fileUrl'] ?? null) === ($default['fileUrl'] ?? null))
                    || (($item['fileName'] ?? null) && ($item['fileName'] ?? null) === ($default['fileName'] ?? null));
            });

            if ($existingIndex === false) {
                $merged[] = $default;

                continue;
            }

            $merged[] = $remaining[$existingIndex];
            unset($remaining[$existingIndex]);
        }

        return array_merge($merged, array_values($remaining));
    }
};
