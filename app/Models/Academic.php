<?php

namespace App\Models;

use App\Support\ProjectUploads;
use Illuminate\Database\Eloquent\Model;

class Academic extends Model
{
    private const DEFAULT_PROGRAM_BOOKLETS = [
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

    private const DEFAULT_ACADEMIC_CALENDARS = [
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

    protected $fillable = [
        'program_booklets',
        'academic_calendars',
    ];

    protected function casts(): array
    {
        return [
            'program_booklets' => 'array',
            'academic_calendars' => 'array',
        ];
    }

    /**
     * Get the single academics record (singleton pattern).
     */
    public static function singleton(): self
    {
        return self::firstOrCreate([], [
            'program_booklets' => self::DEFAULT_PROGRAM_BOOKLETS,
            'academic_calendars' => self::DEFAULT_ACADEMIC_CALENDARS,
        ]);
    }

    public function getProgramBookletsAttribute(mixed $value): array
    {
        return $this->resolveDocumentUrls($this->normalizeDocuments($value));
    }

    public function getAcademicCalendarsAttribute(mixed $value): array
    {
        return $this->resolveDocumentUrls($this->normalizeDocuments($value));
    }

    /**
     * Resolve file URLs for each document in the array.
     */
    private function resolveDocumentUrls(array $documents): array
    {
        return array_map(function ($doc) {
            if (isset($doc['fileName']) && $doc['fileName']) {
                // Use the API route for serving PDFs
                $doc['fileUrl'] = '/api/pages/academics/pdf/' . rawurlencode($doc['fileName']);
            }

            return $doc;
        }, $documents);
    }

    private function normalizeDocuments(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (! is_string($value) || $value === '') {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }

}
