<?php

namespace App\Models;

use App\Support\ProjectUploads;
use Illuminate\Database\Eloquent\Model;

class Academic extends Model
{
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
            'program_booklets' => [],
            'academic_calendars' => [],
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
