<?php

namespace Database\Seeders;

use App\Models\PageData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class FooterPageContentSeeder extends Seeder
{
    public function run(): void
    {
        $sections = $this->sections();

        foreach ($sections as $slug => $data) {
            PageData::query()->updateOrCreate(
                ['slug' => "footer/{$slug}"],
                ['data' => $data]
            );
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function sections(): array
    {
        $now = Carbon::now()->toIso8601String();

        return [
            'audited-statement' => [
                'slug' => 'audited-statement',
                'name' => 'Audited Statement',
                'description' => 'Footer audited statement PDFs.',
                'items' => [
                    [
                        'label' => 'Audited Statement 2021-2022',
                        'description' => 'Income and expenditure statement for FY 2021-22.',
                        'href' => '/pdfs/Facilities/FOOTER/AuditedStatement/2021-22-1.pdf',
                    ],
                    [
                        'label' => 'Audited Statement 2022-2023',
                        'description' => 'Income and expenditure statement for FY 2022-23.',
                        'href' => '/pdfs/Facilities/FOOTER/AuditedStatement/2022-23-1.pdf',
                    ],
                ],
                'updatedAt' => $now,
            ],
        ];
    }
}
