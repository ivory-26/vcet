<?php

namespace Database\Seeders;

use App\Models\Faculty;
use App\Models\FacultySection;
use App\Models\FacultyItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FacultyContentSeeder extends Seeder
{
    public function run(): void
    {
        // Get some active faculties to seed
        $faculties = Faculty::where('is_active', true)->take(10)->get();

        foreach ($faculties as $faculty) {
            foreach ($this->sections() as $sectionData) {
                $items = $sectionData['items'];
                unset($sectionData['items']);

                $section = FacultySection::query()->updateOrCreate(
                    [
                        'faculty_id' => $faculty->id,
                        'slug' => $sectionData['slug']
                    ],
                    $sectionData,
                );

                $this->upsertItems($section, $items);
            }
        }
    }

    private function upsertItems(FacultySection $section, array $items): void 
    {
        foreach ($items as $index => $itemData) {
            $existing = FacultyItem::query()
                ->where('faculty_section_id', $section->id)
                ->where('title', $itemData['title'])
                ->first();

            $values = array_merge($itemData, [
                'faculty_section_id' => $section->id,
                'sort_order' => $itemData['sort_order'] ?? $index,
                'is_active' => $itemData['is_active'] ?? true,
            ]);

            if ($existing) {
                foreach ([
                    'image_name',
                    'image_mime_type',
                    'image_size',
                    'image_content',
                    'pdf_name',
                    'pdf_mime_type',
                    'pdf_size',
                    'pdf_content',
                ] as $column) {
                    if (! array_key_exists($column, $values) || $values[$column] === null) {
                        $values[$column] = $existing->{$column};
                    }
                }
            }

            FacultyItem::query()->updateOrCreate(
                [
                    'faculty_section_id' => $section->id,
                    'title' => $itemData['title'],
                ],
                $values,
            );
        }
    }

    private function sections(): array
    {
        return [
            [
                'slug' => 'qualifications',
                'navigation_title' => 'Qualifications',
                'title' => 'Educational Qualifications',
                'section_type' => 'list',
                'items' => [
                    [
                        'item_type' => 'education',
                        'title' => 'Ph.D.',
                        'subtitle' => 'Computer Science',
                        'description' => 'Completed Ph.D. from a recognized university.',
                    ],
                    [
                        'item_type' => 'education',
                        'title' => 'Master of Engineering',
                        'subtitle' => 'Computer Engineering',
                        'description' => 'Completed Masters with distinction.',
                    ]
                ]
            ],
            [
                'slug' => 'experience',
                'navigation_title' => 'Experience',
                'title' => 'Professional Experience',
                'section_type' => 'list',
                'items' => [
                    [
                        'item_type' => 'work',
                        'title' => 'Teaching Experience',
                        'subtitle' => '10+ Years',
                        'description' => 'Over 10 years of academic teaching experience.',
                    ]
                ]
            ]
        ];
    }
}
