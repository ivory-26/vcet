<?php

namespace Database\Seeders;

use App\Models\HomepageBanner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class HomepageBannerSeeder extends Seeder
{
    /**
     * Only these two banners must be permanently seeded.
     *
     * @var array<int, array{image_name: string, title: string, description: string, sort_order: int}>
     */
    private const FIXED_BANNERS = [
        [
            'image_name' => 'Main Page/Packages/HIGEST_Package_banner.jpg',
            'title' => 'Highest Package',
            'description' => 'Celebrate top placements and student success stories.',
            'sort_order' => 1,
        ],
        [
            'image_name' => 'Main Page/Packages/AICTE-Pamphlet_page-0001.jpg',
            'title' => 'AICTE Pamphlet',
            'description' => 'Latest admission and program highlights.',
            'sort_order' => 2,
        ],
    ];

    public function run(): void
    {
        $allowedPaths = collect(self::FIXED_BANNERS)
            ->map(static fn (array $banner): string => $banner['image_name'])
            ->all();

        HomepageBanner::query()
            ->where('is_fixed', true)
            ->whereNotIn('image_name', $allowedPaths)
            ->delete();

        foreach (self::FIXED_BANNERS as $banner) {
            $relativePath = str_replace('/', DIRECTORY_SEPARATOR, $banner['image_name']);
            $filePath = public_path('images'.DIRECTORY_SEPARATOR.$relativePath);

            if (! File::exists($filePath)) {
                continue;
            }

            HomepageBanner::query()->updateOrCreate([
                'image_name' => $banner['image_name'],
            ], [
                'title' => $banner['title'],
                'description' => $banner['description'],
                'image_mime_type' => File::mimeType($filePath) ?: null,
                'image_size' => File::size($filePath) ?: null,
                'sort_order' => $banner['sort_order'],
                'is_active' => true,
                'is_fixed' => true,
            ]);
        }
    }
}
