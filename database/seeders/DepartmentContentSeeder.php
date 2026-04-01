<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\DepartmentItem;
use App\Models\DepartmentSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DepartmentContentSeeder extends Seeder
{
    public function run(): void
    {
        // "departments 4"
        $departments = [
            'Computer Engineering',
            'Information Technology',
            'Artificial Intelligence & Data Science',
            'Civil Engineering',
        ];

        foreach ($departments as $deptName) {
            $department = Department::firstOrCreate(
                ['slug' => Str::slug($deptName)],
                ['name' => $deptName, 'is_active' => true]
            );

            // apply the same principle
            foreach ($this->sections() as $sectionData) {
                $items = $sectionData['items'];
                unset($sectionData['items']);

                $section = DepartmentSection::query()->updateOrCreate(
                    [
                        'department_id' => $department->id,
                        'slug' => $sectionData['slug'],
                    ],
                    $sectionData,
                );

                $this->upsertItems($section, $items);
            }
        }
    }

    private function upsertItems(DepartmentSection $section, array $items): void
    {
        foreach ($items as $index => $itemData) {
            $existing = DepartmentItem::query()
                ->where('department_section_id', $section->id)
                ->where('title', $itemData['title'])
                ->first();

            $values = array_merge($itemData, [
                'department_section_id' => $section->id,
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

            DepartmentItem::query()->updateOrCreate(
                [
                    'department_section_id' => $section->id,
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
                'slug' => 'about-department',
                'navigation_title' => 'About',
                'title' => 'About the Department',
                'section_type' => 'content',
                'items' => [
                    [
                        'item_type' => 'text',
                        'title' => 'Introduction',
                        'description' => 'Welcome to the department. We focus on academic excellence.',
                    ],
                ],
            ],
            [
                'slug' => 'vision-mission',
                'navigation_title' => 'Vision & Mission',
                'title' => 'Vision & Mission',
                'section_type' => 'list',
                'items' => [
                    [
                        'item_type' => 'vision',
                        'title' => 'Our Vision',
                        'description' => 'To be a center of excellence.',
                    ],
                    [
                        'item_type' => 'mission',
                        'title' => 'Our Mission',
                        'description' => 'To impart quality education.',
                    ],
                ],
            ],
        ];
    }
}
